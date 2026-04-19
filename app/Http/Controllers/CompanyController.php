<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\InterviewQuestion;
use App\Services\CompanyDraftGenerator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class CompanyController extends Controller
{
    public function index(Request $request): View
    {
        $activeGroup = $request->query('group', 'first');

        if (! array_key_exists($activeGroup, Company::PREFERENCE_GROUPS)) {
            $activeGroup = 'first';
        }

        return view('companies.index', [
            'activeGroup' => $activeGroup,
            'companies' => Company::query()
                ->where('preference_group', $activeGroup)
                ->orderByRaw('deadline is null, deadline asc')
                ->orderBy('name')
                ->get(),
            'counts' => Company::query()
                ->selectRaw('preference_group, count(*) as aggregate')
                ->groupBy('preference_group')
                ->pluck('aggregate', 'preference_group'),
            'groups' => Company::PREFERENCE_GROUPS,
        ]);
    }

    public function create(): View
    {
        return view('companies.create', $this->formOptions());
    }

    public function store(Request $request): RedirectResponse
    {
        $company = Company::create($this->validatedCompany($request));

        return redirect()
            ->route('companies.show', $company)
            ->with('status', '企業を追加しました。');
    }

    public function show(Company $company): View
    {
        $company->load(['interviewQuestions' => fn ($query) => $query->latest()]);

        return view('companies.show', [
            'company' => $company,
            'commonQuestions' => InterviewQuestion::query()
                ->whereNull('company_id')
                ->latest()
                ->get(),
        ]);
    }

    public function edit(Company $company): View
    {
        return view('companies.edit', [
            'company' => $company,
            ...$this->formOptions(),
        ]);
    }

    public function update(Request $request, Company $company): RedirectResponse
    {
        $company->update($this->validatedCompany($request));

        return redirect()
            ->route('companies.show', $company)
            ->with('status', '企業情報を更新しました。');
    }

    public function destroy(Company $company): RedirectResponse
    {
        $company->delete();

        return redirect()
            ->route('companies.index')
            ->with('status', '企業を削除しました。');
    }

    public function aiDraft(Request $request, CompanyDraftGenerator $generator): JsonResponse
    {
        $validated = $request->validate([
            'url' => ['required', 'url', 'max:2048'],
        ]);

        try {
            return response()->json([
                'draft' => $generator->generate($validated['url']),
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => $exception->getMessage() ?: 'AI下書きの生成に失敗しました。',
            ], 422);
        }
    }

    private function validatedCompany(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'business_type' => ['required', Rule::in(Company::BUSINESS_TYPES)],
            'preference_group' => ['required', Rule::in(array_keys(Company::PREFERENCE_GROUPS))],
            'url' => ['nullable', 'url', 'max:2048'],
            'deadline' => ['nullable', 'date'],
            'selection_status' => ['required', Rule::in(Company::SELECTION_STATUSES)],
            'motivation' => ['nullable', 'string'],
            'memo' => ['nullable', 'string'],
        ]);
    }

    private function formOptions(): array
    {
        return [
            'businessTypes' => Company::BUSINESS_TYPES,
            'preferenceGroups' => Company::PREFERENCE_GROUPS,
            'selectionStatuses' => Company::SELECTION_STATUSES,
        ];
    }
}

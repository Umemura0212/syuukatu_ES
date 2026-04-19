<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\InterviewQuestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InterviewQuestionController extends Controller
{
    public function index(): View
    {
        return view('questions.index', [
            'commonQuestions' => InterviewQuestion::query()
                ->whereNull('company_id')
                ->latest()
                ->get(),
            'companyQuestions' => InterviewQuestion::query()
                ->with('company')
                ->whereNotNull('company_id')
                ->latest()
                ->get(),
            'companies' => Company::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        InterviewQuestion::create($this->validatedQuestion($request));

        return back()->with('status', '逆質問を追加しました。');
    }

    public function update(Request $request, InterviewQuestion $question): RedirectResponse
    {
        $question->update($this->validatedQuestion($request));

        return back()->with('status', '逆質問を更新しました。');
    }

    public function destroy(InterviewQuestion $question): RedirectResponse
    {
        $question->delete();

        return back()->with('status', '逆質問を削除しました。');
    }

    private function validatedQuestion(Request $request): array
    {
        return $request->validate([
            'company_id' => ['nullable', Rule::exists('companies', 'id')],
            'question' => ['required', 'string'],
            'memo' => ['nullable', 'string'],
            'is_used' => ['nullable', 'boolean'],
        ]) + ['is_used' => false];
    }
}

<div class="rounded-md border border-zinc-200 p-4">
    <form method="POST" action="{{ route('questions.update', $question) }}" class="space-y-3">
        @csrf
        @method('PUT')
        <select name="company_id" class="w-full rounded-md border-zinc-300 text-sm shadow-sm focus:border-emerald-700 focus:ring-emerald-700">
            <option value="">共通逆質問</option>
            @foreach ($companies as $company)
                <option value="{{ $company->id }}" @selected($question->company_id === $company->id)>{{ $company->name }}</option>
            @endforeach
        </select>
        <input name="question" value="{{ $question->question }}" class="w-full rounded-md border-zinc-300 text-sm shadow-sm focus:border-emerald-700 focus:ring-emerald-700">
        <input name="memo" value="{{ $question->memo }}" class="w-full rounded-md border-zinc-300 text-sm shadow-sm focus:border-emerald-700 focus:ring-emerald-700">
        <div class="flex items-center justify-between gap-3">
            <label class="flex items-center gap-2 text-sm text-zinc-600">
                <input type="checkbox" name="is_used" value="1" @checked($question->is_used) class="rounded border-zinc-300 text-emerald-700 focus:ring-emerald-700">
                使用済み
            </label>
            <div class="flex gap-2">
                <button class="rounded-md border border-zinc-300 px-3 py-2 text-sm font-semibold hover:bg-zinc-50">更新</button>
                <button form="delete-question-{{ $question->id }}" class="rounded-md border border-red-300 px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">削除</button>
            </div>
        </div>
    </form>
    <form id="delete-question-{{ $question->id }}" method="POST" action="{{ route('questions.destroy', $question) }}">
        @csrf
        @method('DELETE')
    </form>
</div>

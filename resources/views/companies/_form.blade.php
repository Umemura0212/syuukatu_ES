@csrf

@if (($method ?? 'POST') !== 'POST')
    @method($method)
@endif

<div class="grid grid-cols-12 gap-6">
    <div class="col-span-8 space-y-6">
        <section class="rounded-md border border-zinc-200 bg-white p-6">
            <div class="mb-5 flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold">基本情報</h2>
                    <p class="mt-1 text-sm text-zinc-500">URLからAI下書きを作成できます。生成後も保存前に編集できます。</p>
                </div>
                <button type="button" id="ai-draft-button" class="rounded-md border border-emerald-700 px-4 py-2 text-sm font-semibold text-emerald-800 hover:bg-emerald-50">
                    AI下書き生成
                </button>
            </div>

            <div id="ai-draft-message" class="mb-4 hidden rounded-md px-4 py-3 text-sm"></div>

            <div class="grid grid-cols-2 gap-5">
                <label class="col-span-2 block">
                    <span class="text-sm font-medium text-zinc-700">企業URL</span>
                    <input id="url" name="url" type="url" value="{{ old('url', $company->url ?? '') }}" class="mt-1 w-full rounded-md border-zinc-300 shadow-sm focus:border-emerald-700 focus:ring-emerald-700">
                </label>

                <label class="block">
                    <span class="text-sm font-medium text-zinc-700">企業名</span>
                    <input name="name" type="text" value="{{ old('name', $company->name ?? '') }}" required class="mt-1 w-full rounded-md border-zinc-300 shadow-sm focus:border-emerald-700 focus:ring-emerald-700">
                </label>

                <label class="block">
                    <span class="text-sm font-medium text-zinc-700">締切日</span>
                    <input name="deadline" type="date" value="{{ old('deadline', isset($company) && $company->deadline ? $company->deadline->format('Y-m-d') : '') }}" class="mt-1 w-full rounded-md border-zinc-300 shadow-sm focus:border-emerald-700 focus:ring-emerald-700">
                </label>

                <label class="block">
                    <span class="text-sm font-medium text-zinc-700">事業分類</span>
                    <select id="business_type" name="business_type" required class="mt-1 w-full rounded-md border-zinc-300 shadow-sm focus:border-emerald-700 focus:ring-emerald-700">
                        @foreach ($businessTypes as $type)
                            <option value="{{ $type }}" @selected(old('business_type', $company->business_type ?? '') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="block">
                    <span class="text-sm font-medium text-zinc-700">志望度</span>
                    <select name="preference_group" required class="mt-1 w-full rounded-md border-zinc-300 shadow-sm focus:border-emerald-700 focus:ring-emerald-700">
                        @foreach ($preferenceGroups as $value => $label)
                            <option value="{{ $value }}" @selected(old('preference_group', $company->preference_group ?? 'first') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="col-span-2 block">
                    <span class="text-sm font-medium text-zinc-700">選考ステータス</span>
                    <select name="selection_status" required class="mt-1 w-full rounded-md border-zinc-300 shadow-sm focus:border-emerald-700 focus:ring-emerald-700">
                        @foreach ($selectionStatuses as $status)
                            <option value="{{ $status }}" @selected(old('selection_status', $company->selection_status ?? 'エントリー予定') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
        </section>

        <section class="rounded-md border border-zinc-200 bg-white p-6">
            <h2 class="text-lg font-semibold">企業研究</h2>
            <div class="mt-5 space-y-5">
                <label class="block">
                    <span class="text-sm font-medium text-zinc-700">企業概要</span>
                    <textarea id="description" name="description" rows="7" class="mt-1 w-full rounded-md border-zinc-300 shadow-sm focus:border-emerald-700 focus:ring-emerald-700">{{ old('description', $company->description ?? '') }}</textarea>
                </label>

                <label class="block">
                    <span class="text-sm font-medium text-zinc-700">志望動機・マッチング点</span>
                    <textarea id="motivation" name="motivation" rows="7" class="mt-1 w-full rounded-md border-zinc-300 shadow-sm focus:border-emerald-700 focus:ring-emerald-700">{{ old('motivation', $company->motivation ?? '') }}</textarea>
                </label>

                <label class="block">
                    <span class="text-sm font-medium text-zinc-700">メモ</span>
                    <textarea name="memo" rows="5" class="mt-1 w-full rounded-md border-zinc-300 shadow-sm focus:border-emerald-700 focus:ring-emerald-700">{{ old('memo', $company->memo ?? '') }}</textarea>
                </label>
            </div>
        </section>
    </div>

    <aside class="col-span-4">
        <div class="sticky top-8 rounded-md border border-zinc-200 bg-white p-6">
            <h2 class="text-lg font-semibold">保存</h2>
            <p class="mt-2 text-sm leading-6 text-zinc-600">公開用デモでは架空企業データを使い、実際の選考メモはGitHubに含めない運用にします。</p>
            <div class="mt-6 flex gap-3">
                <button class="rounded-md bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800" type="submit">
                    保存
                </button>
                <a class="rounded-md border border-zinc-300 px-5 py-2.5 text-sm font-semibold text-zinc-700 hover:bg-zinc-50" href="{{ route('companies.index') }}">
                    戻る
                </a>
            </div>
        </div>
    </aside>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const button = document.getElementById('ai-draft-button');
        const message = document.getElementById('ai-draft-message');
        const url = document.getElementById('url');
        const description = document.getElementById('description');
        const businessType = document.getElementById('business_type');
        const motivation = document.getElementById('motivation');

        button?.addEventListener('click', async () => {
            message.className = 'mb-4 rounded-md border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm text-zinc-700';
            message.textContent = 'AI下書きを生成しています。';
            button.disabled = true;

            try {
                const response = await fetch('{{ route('companies.ai-draft') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ url: url.value }),
                });
                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'AI下書きの生成に失敗しました。');
                }

                description.value = data.draft.description || description.value;
                businessType.value = data.draft.business_type || businessType.value;
                motivation.value = data.draft.motivation_draft || motivation.value;
                message.className = 'mb-4 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900';
                message.textContent = 'AI下書きを反映しました。内容を確認して保存してください。';
            } catch (error) {
                message.className = 'mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900';
                message.textContent = error.message;
            } finally {
                button.disabled = false;
            }
        });
    });
</script>

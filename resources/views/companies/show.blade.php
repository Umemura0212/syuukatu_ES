@extends('layouts.app', ['title' => $company->name])

@section('content')
    <div class="mb-8 flex items-start justify-between gap-6">
        <div>
            <div class="mb-3 flex gap-2">
                <span class="rounded-md bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-900">{{ $company->preference_group_label }}</span>
                <span class="rounded-md bg-zinc-100 px-2.5 py-1 text-xs font-semibold text-zinc-700">{{ $company->business_type }}</span>
                <span class="rounded-md bg-sky-100 px-2.5 py-1 text-xs font-semibold text-sky-900">{{ $company->selection_status }}</span>
            </div>
            <h1 class="text-3xl font-semibold">{{ $company->name }}</h1>
            @if ($company->url)
                <a class="mt-2 inline-block text-sm font-medium text-emerald-800 hover:text-emerald-950" href="{{ $company->url }}" target="_blank" rel="noreferrer">{{ $company->url }}</a>
            @endif
        </div>
        <div class="flex gap-3">
            <a href="{{ route('companies.edit', $company) }}" class="rounded-md border border-zinc-300 px-4 py-2 text-sm font-semibold text-zinc-700 hover:bg-zinc-50">編集</a>
            <form method="POST" action="{{ route('companies.destroy', $company) }}" onsubmit="return confirm('この企業を削除しますか？');">
                @csrf
                @method('DELETE')
                <button class="rounded-md border border-red-300 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">削除</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-12 gap-6">
        <div class="col-span-8 space-y-6">
            <section class="rounded-md border border-zinc-200 bg-white p-6">
                <h2 class="text-lg font-semibold">企業概要</h2>
                <p class="mt-4 whitespace-pre-wrap leading-7 text-zinc-700">{{ $company->description ?: '未入力' }}</p>
            </section>

            <section class="rounded-md border border-zinc-200 bg-white p-6">
                <h2 class="text-lg font-semibold">志望動機・マッチング点</h2>
                <p class="mt-4 whitespace-pre-wrap leading-7 text-zinc-700">{{ $company->motivation ?: '未入力' }}</p>
            </section>

            <section class="rounded-md border border-zinc-200 bg-white p-6">
                <h2 class="text-lg font-semibold">メモ</h2>
                <p class="mt-4 whitespace-pre-wrap leading-7 text-zinc-700">{{ $company->memo ?: '未入力' }}</p>
            </section>

            <section class="rounded-md border border-zinc-200 bg-white p-6">
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="text-lg font-semibold">企業別逆質問</h2>
                    <a href="{{ route('questions.index') }}" class="text-sm font-semibold text-emerald-800 hover:text-emerald-950">逆質問一覧</a>
                </div>

                <form method="POST" action="{{ route('questions.store') }}" class="mb-6 grid grid-cols-12 gap-3 rounded-md bg-zinc-50 p-4">
                    @csrf
                    <input type="hidden" name="company_id" value="{{ $company->id }}">
                    <input name="question" class="col-span-7 rounded-md border-zinc-300 text-sm shadow-sm focus:border-emerald-700 focus:ring-emerald-700" placeholder="質問内容">
                    <input name="memo" class="col-span-3 rounded-md border-zinc-300 text-sm shadow-sm focus:border-emerald-700 focus:ring-emerald-700" placeholder="メモ">
                    <button class="col-span-2 rounded-md bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">追加</button>
                </form>

                <div class="space-y-3">
                    @forelse ($company->interviewQuestions as $question)
                        <div class="rounded-md border border-zinc-200 p-4">
                            <form method="POST" action="{{ route('questions.update', $question) }}" class="grid grid-cols-12 gap-3">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="company_id" value="{{ $company->id }}">
                                <input name="question" value="{{ $question->question }}" class="col-span-6 rounded-md border-zinc-300 text-sm shadow-sm focus:border-emerald-700 focus:ring-emerald-700">
                                <input name="memo" value="{{ $question->memo }}" class="col-span-3 rounded-md border-zinc-300 text-sm shadow-sm focus:border-emerald-700 focus:ring-emerald-700">
                                <label class="col-span-1 flex items-center gap-2 text-sm text-zinc-600">
                                    <input type="checkbox" name="is_used" value="1" @checked($question->is_used) class="rounded border-zinc-300 text-emerald-700 focus:ring-emerald-700">
                                    使用
                                </label>
                                <button class="col-span-1 rounded-md border border-zinc-300 px-3 py-2 text-sm font-semibold hover:bg-zinc-50">更新</button>
                                <button form="delete-question-{{ $question->id }}" class="col-span-1 rounded-md border border-red-300 px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">削除</button>
                            </form>
                            <form id="delete-question-{{ $question->id }}" method="POST" action="{{ route('questions.destroy', $question) }}">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    @empty
                        <p class="text-sm text-zinc-500">企業別の逆質問はまだありません。</p>
                    @endforelse
                </div>
            </section>
        </div>

        <aside class="col-span-4 space-y-6">
            <section class="rounded-md border border-zinc-200 bg-white p-6">
                <h2 class="text-lg font-semibold">エントリー情報</h2>
                <dl class="mt-5 space-y-4 text-sm">
                    <div>
                        <dt class="font-medium text-zinc-500">締切日</dt>
                        <dd class="mt-1 font-semibold">{{ $company->deadline ? $company->deadline->format('Y/m/d') : '未設定' }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-zinc-500">選考ステータス</dt>
                        <dd class="mt-1 font-semibold">{{ $company->selection_status }}</dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-md border border-zinc-200 bg-white p-6">
                <h2 class="text-lg font-semibold">共通逆質問</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($commonQuestions as $question)
                        <div class="rounded-md bg-zinc-50 p-3 text-sm">
                            <p class="font-medium">{{ $question->question }}</p>
                            @if ($question->memo)
                                <p class="mt-1 text-zinc-500">{{ $question->memo }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-zinc-500">共通逆質問はまだありません。</p>
                    @endforelse
                </div>
            </section>
        </aside>
    </div>
@endsection

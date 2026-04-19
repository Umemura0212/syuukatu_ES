@extends('layouts.app', ['title' => '逆質問リスト'])

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-semibold">逆質問リスト</h1>
        <p class="mt-2 text-zinc-600">共通で使う質問と、企業別に用意する質問をまとめて管理します。</p>
    </div>

    <section class="mb-8 rounded-md border border-zinc-200 bg-white p-6">
        <h2 class="text-lg font-semibold">逆質問を追加</h2>
        <form method="POST" action="{{ route('questions.store') }}" class="mt-5 grid grid-cols-12 gap-4">
            @csrf
            <select name="company_id" class="col-span-3 rounded-md border-zinc-300 shadow-sm focus:border-emerald-700 focus:ring-emerald-700">
                <option value="">共通逆質問</option>
                @foreach ($companies as $company)
                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                @endforeach
            </select>
            <input name="question" class="col-span-5 rounded-md border-zinc-300 shadow-sm focus:border-emerald-700 focus:ring-emerald-700" placeholder="質問内容">
            <input name="memo" class="col-span-3 rounded-md border-zinc-300 shadow-sm focus:border-emerald-700 focus:ring-emerald-700" placeholder="メモ">
            <button class="col-span-1 rounded-md bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">追加</button>
        </form>
    </section>

    <div class="grid grid-cols-2 gap-6">
        <section class="rounded-md border border-zinc-200 bg-white p-6">
            <h2 class="text-lg font-semibold">共通逆質問</h2>
            <div class="mt-5 space-y-3">
                @forelse ($commonQuestions as $question)
                    @include('questions._row', ['question' => $question, 'companies' => $companies])
                @empty
                    <p class="text-sm text-zinc-500">共通逆質問はまだありません。</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-md border border-zinc-200 bg-white p-6">
            <h2 class="text-lg font-semibold">企業別逆質問</h2>
            <div class="mt-5 space-y-3">
                @forelse ($companyQuestions as $question)
                    @include('questions._row', ['question' => $question, 'companies' => $companies])
                @empty
                    <p class="text-sm text-zinc-500">企業別逆質問はまだありません。</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection

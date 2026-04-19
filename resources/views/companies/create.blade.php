@extends('layouts.app', ['title' => '企業追加'])

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-semibold">企業追加</h1>
        <p class="mt-2 text-zinc-600">URLと基本情報を入力して、就活用の企業研究メモを作成します。</p>
    </div>

    <form method="POST" action="{{ route('companies.store') }}">
        @include('companies._form')
    </form>
@endsection

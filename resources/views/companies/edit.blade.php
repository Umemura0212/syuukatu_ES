@extends('layouts.app', ['title' => '企業編集'])

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-semibold">企業編集</h1>
        <p class="mt-2 text-zinc-600">{{ $company->name }} の情報を更新します。</p>
    </div>

    <form method="POST" action="{{ route('companies.update', $company) }}">
        @include('companies._form', ['method' => 'PUT'])
    </form>
@endsection

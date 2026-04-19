<!doctype html>
<html lang="ja">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ?? '就活企業管理' }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-stone-50 text-zinc-900">
        <div class="border-b border-zinc-200 bg-white">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-8 py-5">
                <a href="{{ route('companies.index') }}" class="text-xl font-semibold tracking-normal">就活企業管理</a>
                <nav class="flex items-center gap-2 text-sm font-medium">
                    <a class="rounded-md px-4 py-2 text-zinc-700 hover:bg-zinc-100" href="{{ route('companies.index') }}">企業一覧</a>
                    <a class="rounded-md px-4 py-2 text-zinc-700 hover:bg-zinc-100" href="{{ route('questions.index') }}">逆質問</a>
                    <a class="rounded-md bg-emerald-700 px-4 py-2 text-white hover:bg-emerald-800" href="{{ route('companies.create') }}">企業追加</a>
                </nav>
            </div>
        </div>

        <main class="mx-auto max-w-7xl px-8 py-8">
            @if (session('status'))
                <div class="mb-6 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
                    <p class="font-semibold">入力内容を確認してください。</p>
                    <ul class="mt-2 list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </body>
</html>

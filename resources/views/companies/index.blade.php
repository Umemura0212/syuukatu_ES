@extends('layouts.app', ['title' => '企業一覧'])

@section('content')
    <div class="mb-8 flex items-end justify-between gap-6">
        <div>
            <h1 class="text-3xl font-semibold">企業一覧</h1>
            <p class="mt-2 text-zinc-600">志望群ごとに企業、事業分類、選考状態、締切を確認できます。</p>
        </div>
        <a href="{{ route('companies.create') }}" class="rounded-md bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">企業を追加</a>
    </div>

    <div class="mb-6 flex gap-2 border-b border-zinc-200">
        @foreach ($groups as $value => $label)
            <a
                href="{{ route('companies.index', ['group' => $value]) }}"
                class="-mb-px border-b-2 px-5 py-3 text-sm font-semibold {{ $activeGroup === $value ? 'border-emerald-700 text-emerald-800' : 'border-transparent text-zinc-500 hover:text-zinc-900' }}"
            >
                {{ $label }}
                <span class="ml-2 rounded-full bg-zinc-100 px-2 py-0.5 text-xs text-zinc-600">{{ $counts[$value] ?? 0 }}</span>
            </a>
        @endforeach
    </div>

    <div class="overflow-hidden rounded-md border border-zinc-200 bg-white">
        <table class="w-full table-fixed">
            <thead class="bg-zinc-50 text-left text-sm text-zinc-600">
                <tr>
                    <th class="w-5/12 px-5 py-3 font-semibold">企業名</th>
                    <th class="w-2/12 px-5 py-3 font-semibold">事業分類</th>
                    <th class="w-2/12 px-5 py-3 font-semibold">選考状態</th>
                    <th class="w-2/12 px-5 py-3 font-semibold">締切</th>
                    <th class="w-1/12 px-5 py-3 font-semibold"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 text-sm">
                @forelse ($companies as $company)
                    <tr class="hover:bg-stone-50">
                        <td class="px-5 py-4">
                            <a class="font-semibold text-zinc-900 hover:text-emerald-800" href="{{ route('companies.show', $company) }}">{{ $company->name }}</a>
                            @if ($company->url)
                                <div class="mt-1 truncate text-xs text-zinc-500">{{ $company->url }}</div>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <span class="rounded-md bg-zinc-100 px-2.5 py-1 text-xs font-semibold text-zinc-700">{{ $company->business_type }}</span>
                        </td>
                        <td class="px-5 py-4">{{ $company->selection_status }}</td>
                        <td class="px-5 py-4">
                            @if ($company->deadline)
                                <div>{{ $company->deadline->format('Y/m/d') }}</div>
                                @if ($company->deadline_status === 'expired')
                                    <span class="mt-1 inline-block rounded-md bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-800">期限切れ</span>
                                @elseif ($company->deadline_status === 'soon')
                                    <span class="mt-1 inline-block rounded-md bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">7日以内</span>
                                @endif
                            @else
                                <span class="text-zinc-400">未設定</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right">
                            <a class="text-sm font-semibold text-emerald-800 hover:text-emerald-950" href="{{ route('companies.show', $company) }}">詳細</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-12 text-center text-zinc-500">この志望群の企業はまだありません。</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@extends('layouts.admin')

@section('title', $module['title'])
@section('heading', $module['title'])

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm text-slate-600">Kelola data {{ strtolower($module['title']) }} portal.</p>
            <h2 class="mt-1 font-display text-2xl font-bold">Daftar {{ $module['title'] }}</h2>
        </div>
        @if (! isset($module['fixed_slug']) || $records->total() === 0)
            <a href="{{ route($module['route'].'.create') }}" class="inline-flex items-center justify-center rounded bg-[#0F294A] px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-950">+ Tambah data</a>
        @endif
    </div>

    <form method="GET" action="{{ route($module['route'].'.index') }}" class="mb-5 flex flex-col gap-3 rounded-lg border border-slate-200 bg-white p-4 sm:flex-row">
        <label for="q" class="sr-only">Cari {{ strtolower($module['title']) }}</label>
        <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Cari {{ strtolower($module['title']) }}..." class="min-w-0 flex-1 rounded border-slate-300 text-sm focus:border-blue-900 focus:ring-blue-900">
        <button class="rounded bg-[#0F294A] px-5 py-2 text-sm font-semibold text-white">Cari</button>
        @if ($search !== '')<a href="{{ route($module['route'].'.index') }}" class="rounded border border-slate-300 px-4 py-2 text-center text-sm font-semibold">Hapus pencarian</a>@endif
    </form>

    <div class="overflow-hidden rounded-lg border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] border-collapse text-left text-sm">
                <thead class="bg-slate-100 text-slate-700"><tr>
                    @php
                        $columns = collect($module['list_fields'] ?? collect($module['fields'])
                            ->filter(fn ($field) => ! in_array($field['type'], ['textarea', 'image', 'password'], true))
                            ->map(fn ($field, $name) => ['name' => $name, 'label' => $field['label']])
                            ->take(3)->all());
                    @endphp
                    @foreach ($columns as $column)<th class="px-4 py-3 font-semibold">{{ $column['label'] }}</th>@endforeach
                    @if (isset($module['status']))<th class="px-4 py-3 font-semibold">Status</th>@endif
                    <th class="px-4 py-3 text-right font-semibold">Tindakan</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($records as $record)
                        <tr class="hover:bg-slate-50">
                            @foreach ($columns as $column)
                                <td class="max-w-sm px-4 py-3 align-top text-slate-700">{{ \Illuminate\Support\Str::limit((string) data_get($record, $column['name']), 100) }}</td>
                            @endforeach
                            @if (isset($module['status']))
                                <td class="px-4 py-3"><span @class(['rounded px-2 py-1 text-xs font-semibold', 'bg-green-100 text-green-800' => $record->{$module['status']}, 'bg-slate-100 text-slate-600' => ! $record->{$module['status']}])>{{ $record->{$module['status']} ? 'Aktif' : 'Nonaktif' }}</span></td>
                            @endif
                            <td class="px-4 py-3"><div class="flex justify-end gap-2">
                                <a href="{{ route($module['route'].'.edit', $record->getKey()) }}" class="rounded border border-slate-300 px-3 py-1.5 text-xs font-semibold hover:bg-slate-100">Ubah</a>
                                <form method="POST" action="{{ route($module['route'].'.destroy', $record->getKey()) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="rounded border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">Hapus</button></form>
                            </div></td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ $columns->count() + (isset($module['status']) ? 2 : 1) }}" class="px-4 py-12 text-center text-slate-500">Belum ada data yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($records->hasPages())<div class="border-t border-slate-200 px-4 py-3">{{ $records->links() }}</div>@endif
    </div>
@endsection

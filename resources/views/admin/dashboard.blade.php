@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard Admin')

@section('content')
    <div class="mb-7">
        <p class="text-sm text-slate-600">{{ now()->translatedFormat('l, d F Y') }}</p>
        <h2 class="mt-1 font-display text-2xl font-bold">Selamat datang, {{ auth()->user()->name }}.</h2>
        <p class="mt-1 text-sm text-slate-600">Ringkasan konten Portal Institut Teknologi.</p>
    </div>
    <section aria-label="Ringkasan konten" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $label => $count)
            <article class="rounded-lg border border-slate-200 bg-white p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</p>
                <p class="mt-2 font-display text-3xl font-bold text-[#0F294A]">{{ number_format($count) }}</p>
                <p class="mt-1 text-sm text-slate-500">Data tersimpan</p>
            </article>
        @endforeach
    </section>
    <section class="mt-8 rounded-lg border border-slate-200 bg-white p-5 sm:p-6">
        <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
            <div><h2 class="font-display text-xl font-bold">Modul pengelolaan</h2><p class="mt-1 text-sm text-slate-600">Pilih modul yang ingin dikelola.</p></div>
        </div>
        <nav class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3" aria-label="Modul admin">
            @foreach ($modules as $label => $url)
                <a href="{{ $url }}" class="flex items-center justify-between rounded border border-slate-200 p-4 font-semibold text-[#0F294A] transition hover:border-[#0F294A] hover:bg-slate-50">
                    <span>{{ $label }}</span><span aria-hidden="true">→</span>
                </a>
            @endforeach
        </nav>
    </section>
@endsection

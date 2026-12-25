@extends('layouts.public')

@section('title', $researcher['name'].' — Peneliti ITK')

@section('content')
    <div class="mx-auto max-w-7xl space-y-9 px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-sm text-muted"><a href="{{ route('home') }}" class="hover:text-primary">Beranda</a><span aria-hidden="true">/</span><a href="{{ route('researchers.index') }}" class="hover:text-primary">Peneliti</a><span aria-hidden="true">/</span><span class="text-primary">Profil</span></nav>
        <section class="grid items-center gap-7 rounded-2xl border border-line bg-panel p-6 sm:p-8 md:grid-cols-12 lg:p-10" aria-label="Identitas peneliti">
            <div class="md:col-span-3">
                @if ($researcher['image'] && \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->exists($researcher['image']))
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($researcher['image']) }}" alt="Foto {{ $researcher['name'] }}" class="mx-auto h-48 w-48 rounded-2xl object-cover sm:h-56 sm:w-56">
                @else
                    <div class="mx-auto grid h-48 w-48 place-items-center rounded-2xl bg-gradient-to-br from-primary via-slate-700 to-accent/80 font-display text-7xl font-bold text-white sm:h-56 sm:w-56" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($researcher['name'], 0, 1)) }}</div>
                @endif
            </div>
            <div class="space-y-5 md:col-span-9">
                <div><p class="text-xs font-semibold uppercase tracking-widest text-accent">NIDN: {{ $researcher['nidn'] }} · {{ $researcher['position'] }}</p><h1 class="mt-2 font-display text-3xl font-bold leading-tight sm:text-4xl">{{ $researcher['name'] }}</h1><p class="mt-2 text-base text-muted">Program Studi {{ $researcher['program'] }}</p></div>
                <p class="leading-7 text-muted">{{ $researcher['bio'] }}</p>
                <div class="flex flex-wrap gap-3"><div class="rounded-lg border border-line bg-soft px-4 py-3"><span class="block font-display text-2xl font-bold text-primary">{{ $researcher['publications_count'] }}</span><span class="text-xs text-muted">Publikasi</span></div><div class="rounded-lg border border-line bg-soft px-4 py-3"><span class="block font-display text-2xl font-bold text-accent">{{ count($publications) }}</span><span class="text-xs text-muted">Karya di portal</span></div></div>
                <div class="border-t border-line pt-4"><h2 class="text-sm font-semibold">Bidang riset utama</h2><div class="mt-3 flex flex-wrap gap-2">@foreach ($researcher['interests'] as $interest)<span class="rounded bg-primary-soft px-3 py-1.5 text-xs font-semibold text-primary">{{ $interest }}</span>@endforeach</div></div>
                <a href="mailto:{{ $researcher['email'] }}" class="inline-flex items-center gap-2 text-sm font-semibold text-primary hover:text-accent">✉ {{ $researcher['email'] }}</a>
            </div>
        </section>
        <section class="space-y-5" aria-label="Daftar publikasi peneliti"><div class="flex flex-wrap items-end justify-between gap-3 border-b border-line pb-4"><x-public.section-title eyebrow="Karya Ilmiah" title="Publikasi peneliti" /><a href="{{ route('publications.index') }}" class="text-sm font-semibold text-primary hover:text-accent">Lihat repositori utama →</a></div><div class="grid gap-4">@forelse ($publications as $publication)<x-public.publication-card :publication="$publication" />@empty<p class="rounded-xl border border-line bg-panel p-6 text-sm text-muted">Belum ada publikasi yang diterbitkan untuk profil ini.</p>@endforelse</div></section>
    </div>
@endsection

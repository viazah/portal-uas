@extends('layouts.public')

@section('title', $publication['title'].' — Publikasi ITK')

@section('content')
    <div class="mx-auto max-w-7xl space-y-8 px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-sm text-muted"><a href="{{ route('home') }}" class="hover:text-primary">Beranda</a><span aria-hidden="true">/</span><a href="{{ route('publications.index') }}" class="hover:text-primary">Publikasi &amp; Riset</a><span aria-hidden="true">/</span><span class="text-primary">Detail publikasi</span></nav>
        <section class="space-y-5 rounded-2xl border border-line bg-panel p-6 sm:p-8 lg:p-10" aria-label="Informasi utama publikasi">
            <div class="flex flex-wrap items-center gap-2"><span class="rounded bg-primary-soft px-3 py-1.5 text-xs font-semibold text-primary">{{ $publication['type'] }}</span><span class="rounded bg-accent-soft px-3 py-1.5 text-xs font-semibold text-accent">Tahun terbit: {{ $publication['year'] }}</span><span class="text-sm text-muted">{{ $publication['program'] }}</span></div>
            <h1 class="font-display text-3xl font-bold leading-tight sm:text-4xl">{{ $publication['title'] }}</h1>
            <div class="space-y-2 text-sm leading-6 text-muted"><p><strong class="text-ink">Penulis:</strong> {{ $publication['authors'] }}</p><p><strong class="text-ink">Tempat terbit:</strong> {{ $publication['venue'] }}</p>@if($publication['doi'])<p><strong class="text-ink">DOI atau sumber:</strong> {{ $publication['doi'] }}</p>@endif</div>
            <div class="flex flex-wrap gap-3 border-t border-line pt-5">@if($publication['doi'])<a href="{{ $publication['doi'] }}" target="_blank" rel="noopener noreferrer" class="rounded-lg bg-primary px-5 py-3 text-sm font-semibold text-white hover:bg-primary/90">Buka DOI atau sumber ↗</a>@endif<a href="{{ route('publications.index') }}" class="rounded-lg border border-line bg-panel px-5 py-3 text-sm font-semibold text-primary hover:bg-soft">← Kembali ke daftar</a></div>
        </section>
        <div class="grid items-start gap-6 lg:grid-cols-12">
            <section class="space-y-5 rounded-2xl border border-line bg-panel p-6 sm:p-8 lg:col-span-8" aria-label="Abstrak publikasi"><h2 class="border-b border-line pb-4 font-display text-2xl font-bold">Abstrak</h2><p class="max-w-prose text-base leading-8 text-muted">{{ $publication['abstract'] }}</p></section>
            <aside class="space-y-4 rounded-2xl border border-line bg-panel p-6 lg:col-span-4" aria-label="Profil singkat peneliti"><span class="text-xs font-semibold uppercase tracking-widest text-accent">Peneliti utama</span><div class="flex items-center gap-3"><span class="grid h-16 w-16 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-primary to-slate-600 font-display text-2xl font-bold text-white" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($researcher['name'], 0, 1)) }}</span><div><h2 class="font-display font-semibold">{{ $researcher['name'] }}</h2><p class="text-sm text-muted">{{ $researcher['position'] }}</p></div></div><p class="border-t border-line pt-4 text-sm leading-6 text-muted">Program Studi {{ $researcher['program'] }}, Institut Teknologi Khatulistiwa.</p><a href="{{ route('researchers.show', $researcher['slug']) }}" class="block rounded-lg bg-accent px-4 py-3 text-center text-sm font-semibold text-white hover:opacity-90">Lihat profil peneliti</a></aside>
        </div>
        <section class="space-y-5 border-t border-line pt-7"><x-public.section-title eyebrow="Referensi Lanjutan" title="Publikasi terkait" /><div class="grid gap-4 md:grid-cols-3">@foreach ($related as $item)<x-public.publication-card :publication="$item" />@endforeach</div></section>
    </div>
@endsection

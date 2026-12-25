@extends('layouts.public')

@section('title', 'Berita Kampus — Institut Teknologi Khatulistiwa')

@section('content')
    <div class="mx-auto max-w-7xl space-y-8 px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <div class="border-b border-line pb-7"><x-public.section-title eyebrow="Warta Kampus" title="Berita & Pengumuman" description="Liputan kegiatan akademik, prestasi mahasiswa, kolaborasi, dan perkembangan riset di lingkungan ITK." level="h1" /></div>
        <div class="flex items-end justify-between gap-4"><h2 class="font-display text-xl font-bold">Arsip Berita</h2><span class="text-sm text-muted">{{ count($news) }} artikel</span></div>
        <section class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3" aria-label="Daftar berita kampus">
            @foreach ($news as $article)<x-public.news-card :article="$article" />@endforeach
        </section>
    </div>
@endsection

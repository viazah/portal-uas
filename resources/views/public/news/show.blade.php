@extends('layouts.public')

@section('title', $article['title'].' — Berita ITK')

@section('content')
    <article class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-sm text-muted"><a href="{{ route('home') }}" class="hover:text-primary">Beranda</a><span aria-hidden="true">/</span><a href="{{ route('news.index') }}" class="hover:text-primary">Berita</a><span aria-hidden="true">/</span><span class="text-primary">Artikel</span></nav>
        @if ($article['image'] && \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->exists($article['image']))
            <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($article['image']) }}" alt="{{ $article['title'] }}" class="mb-8 h-64 w-full rounded-2xl object-cover sm:h-80">
        @else
            <div class="mb-8 grid min-h-64 place-items-center overflow-hidden rounded-2xl bg-gradient-to-br from-sky-900 via-blue-800 to-primary p-8 text-white sm:min-h-80"><span class="rounded-full border border-white/30 bg-white/10 px-6 py-4 font-semibold backdrop-blur">{{ $article['category'] }}</span></div>
        @endif
        <header class="space-y-4 border-b border-line pb-6"><div class="flex flex-wrap items-center gap-3 text-sm"><span class="rounded bg-primary-soft px-3 py-1 font-semibold text-primary">{{ $article['category'] }}</span><time class="text-muted">{{ $article['date'] }}</time></div><h1 class="font-display text-3xl font-bold leading-tight sm:text-4xl">{{ $article['title'] }}</h1><p class="text-lg leading-7 text-muted">{{ $article['excerpt'] }}</p></header>
        <div class="prose prose-slate mt-7 max-w-none space-y-5 text-base leading-8 text-ink">@foreach ($article['body'] as $paragraph)<p>{{ $paragraph }}</p>@endforeach</div>
        <footer class="mt-10 flex flex-wrap items-center justify-between gap-4 border-t border-line pt-6"><a href="{{ route('news.index') }}" class="font-semibold text-primary hover:text-accent">← Kembali ke berita</a><a href="{{ route('publications.index') }}" class="rounded-lg bg-accent px-4 py-2.5 text-sm font-semibold text-white hover:opacity-90">Lihat publikasi riset →</a></footer>
    </article>
@endsection

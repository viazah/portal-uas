@extends('layouts.public')

@section('title', $article['title'].' — Berita ITK')

@section('content')
    <article class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-sm text-muted"><a href="{{ route('home') }}" class="hover:text-primary">Beranda</a><span aria-hidden="true">/</span><a href="{{ route('news.index') }}" class="hover:text-primary">Berita</a><span aria-hidden="true">/</span><span class="text-primary">Artikel</span></nav>
        <div class="relative mb-8 h-64 overflow-hidden rounded-2xl sm:h-80">
            <img src="{{ $article['image'] ? \Illuminate\Support\Facades\Storage::url($article['image']) : asset('images/default-image.svg') }}" alt="{{ $article['title'] }}" class="h-full w-full object-cover">
            @unless ($article['image'])<span class="absolute inset-0 grid place-items-center p-8 text-white"><span class="rounded-full border border-white/30 bg-white/10 px-6 py-4 font-semibold backdrop-blur">{{ $article['category'] }}</span></span>@endunless
        </div>
        <header class="space-y-4 border-b border-line pb-6"><div class="flex flex-wrap items-center gap-3 text-sm"><span class="rounded bg-primary-soft px-3 py-1 font-semibold text-primary">{{ $article['category'] }}</span><time class="text-muted">{{ $article['date'] }}</time></div><h1 class="font-display text-3xl font-bold leading-tight sm:text-4xl">{{ $article['title'] }}</h1><p class="text-lg leading-7 text-muted">{{ $article['excerpt'] }}</p></header>
        <div class="prose prose-slate mt-7 max-w-none space-y-5 text-base leading-8 text-ink">@foreach ($article['body'] as $paragraph)<p>{{ $paragraph }}</p>@endforeach</div>
        <footer class="mt-10 flex flex-wrap items-center justify-between gap-4 border-t border-line pt-6"><a href="{{ route('news.index') }}" class="font-semibold text-primary hover:text-accent">← Kembali ke berita</a><a href="{{ route('publications.index') }}" class="rounded-lg bg-accent px-4 py-2.5 text-sm font-semibold text-white hover:opacity-90">Lihat publikasi riset →</a></footer>
    </article>
@endsection

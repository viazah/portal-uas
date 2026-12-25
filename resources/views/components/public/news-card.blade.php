@props(['article'])
@php
    $cover = 'from-sky-900 via-blue-800 to-primary';
@endphp
<article class="flex h-full flex-col overflow-hidden rounded-xl border border-line bg-panel transition duration-200 hover:-translate-y-1 hover:shadow-lg">
    <a href="{{ route('news.show', $article['slug']) }}" class="group block">
        <div class="relative grid h-48 place-items-center overflow-hidden bg-gradient-to-br {{ $cover }} text-white">
            @if ($article['image'] && \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->exists($article['image']))
                <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($article['image']) }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-70">
            @else
                <div class="absolute -right-6 -top-10 h-48 w-48 rounded-full border border-white/20"></div>
                <div class="absolute -bottom-20 -left-10 h-52 w-52 rounded-full border border-white/20"></div>
            @endif
            <span class="relative rounded-full border border-white/30 bg-white/10 px-6 py-4 text-sm font-semibold tracking-wide backdrop-blur">{{ $article['category'] }}</span>
        </div>
    </a>
    <div class="flex flex-1 flex-col gap-3 p-5">
        <div class="flex items-center justify-between gap-2 text-xs font-semibold text-muted">
            <span class="uppercase tracking-wide text-accent">{{ $article['category'] }}</span>
            <time>{{ $article['date'] }}</time>
        </div>
        <h3 class="font-display text-lg font-semibold leading-snug text-ink">
            <a href="{{ route('news.show', $article['slug']) }}" class="hover:text-primary">{{ $article['title'] }}</a>
        </h3>
        <p class="flex-1 text-sm leading-6 text-muted">{{ $article['excerpt'] }}</p>
        <a href="{{ route('news.show', $article['slug']) }}" class="inline-flex items-center gap-2 pt-2 text-sm font-semibold text-primary hover:text-accent">Baca selengkapnya <span aria-hidden="true">→</span></a>
    </div>
</article>

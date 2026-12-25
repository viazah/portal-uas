@props(['publication'])
<article class="flex h-full flex-col gap-4 rounded-xl border border-line bg-panel p-5 transition hover:border-primary/40 hover:shadow-md sm:p-6">
    <header class="flex flex-col gap-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="inline-flex rounded bg-primary-soft px-2.5 py-1 text-xs font-semibold text-primary">{{ $publication['type'] }}</span>
            <span class="text-xs font-semibold tabular-nums text-muted">{{ $publication['year'] }}</span>
        </div>
        <h3 class="font-display text-lg font-semibold leading-snug text-ink">
            <a href="{{ route('publications.show', $publication['slug']) }}" class="hover:text-primary">{{ $publication['title'] }}</a>
        </h3>
        <p class="text-sm text-muted">{{ $publication['researcher'] }} <span class="px-1 text-accent">•</span> {{ $publication['program'] }}</p>
    </header>
    <p class="flex-1 text-sm leading-6 text-muted">{{ \Illuminate\Support\Str::limit($publication['abstract'], 180) }}</p>
    <footer class="flex flex-wrap items-center justify-between gap-3 border-t border-line pt-4">
        <a href="{{ route('publications.show', $publication['slug']) }}" class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary/90">Lihat detail <span aria-hidden="true">→</span></a>
        <a href="{{ route('researchers.show', $publication['researcher_slug']) }}" class="text-sm font-semibold text-primary hover:text-accent">Profil peneliti</a>
    </footer>
</article>

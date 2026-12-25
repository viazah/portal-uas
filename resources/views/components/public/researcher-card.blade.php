@props(['researcher'])
<article class="flex h-full flex-col rounded-xl border border-line bg-panel p-6 transition hover:border-primary/40 hover:shadow-md">
    <div class="flex items-center gap-4">
        @if ($researcher['image'] && \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->exists($researcher['image']))
            <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($researcher['image']) }}" alt="Foto {{ $researcher['name'] }}" class="h-16 w-16 shrink-0 rounded-xl object-cover">
        @else
            <div class="grid h-16 w-16 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-primary to-slate-600 font-display text-2xl font-bold text-white" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($researcher['name'], 0, 1)) }}</div>
        @endif
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-accent">{{ $researcher['position'] }}</p>
            <h2 class="mt-1 font-display text-lg font-semibold leading-snug text-ink"><a href="{{ route('researchers.show', $researcher['slug']) }}" class="hover:text-primary">{{ $researcher['name'] }}</a></h2>
            <p class="mt-1 text-sm text-muted">{{ $researcher['program'] }}</p>
        </div>
    </div>
    <p class="mt-5 flex-1 text-sm leading-6 text-muted">{{ $researcher['bio'] }}</p>
    <div class="mt-4 flex flex-wrap gap-2">
        @foreach (array_slice($researcher['interests'], 0, 3) as $interest)
            <span class="rounded bg-soft px-2.5 py-1 text-xs text-primary">{{ $interest }}</span>
        @endforeach
    </div>
    <a href="{{ route('researchers.show', $researcher['slug']) }}" class="mt-5 inline-flex items-center gap-2 border-t border-line pt-4 text-sm font-semibold text-primary hover:text-accent">Lihat profil <span aria-hidden="true">→</span></a>
</article>

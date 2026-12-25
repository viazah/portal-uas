@props(['eyebrow', 'title', 'description' => null, 'level' => 'h2'])
<div {{ $attributes->class(['flex flex-col gap-2']) }}>
    <span class="text-xs font-semibold uppercase tracking-widest text-accent">{{ $eyebrow }}</span>
    @if ($level === 'h1')
        <h1 class="font-display text-3xl font-bold leading-tight text-ink sm:text-4xl">{{ $title }}</h1>
    @else
        <h2 class="font-display text-2xl font-bold leading-tight text-ink">{{ $title }}</h2>
    @endif
    @if ($description)
        <p class="max-w-3xl text-base leading-7 text-muted">{{ $description }}</p>
    @endif
</div>

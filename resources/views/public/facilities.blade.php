@extends('layouts.public')

@section('title', 'Fasilitas Kampus — Institut Teknologi Khatulistiwa')

@section('content')
    <div class="mx-auto max-w-7xl space-y-10 px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <x-public.section-title eyebrow="Sarana Pembelajaran & Riset" title="Fasilitas Kampus" description="Ruang dan peralatan yang mendukung pembelajaran, eksplorasi ilmiah, serta kolaborasi lintas disiplin." level="h1" />
        <section class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($facilities as $facility)
                <article class="overflow-hidden rounded-xl border border-line bg-panel transition hover:-translate-y-1 hover:shadow-lg">
                    @if($facility->image && rescue(fn () => \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->exists($facility->image), false))<img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($facility->image) }}" alt="{{ $facility->name }}" class="h-44 w-full object-cover">@else<div class="grid h-44 place-items-center bg-gradient-to-br from-primary via-slate-700 to-accent text-5xl text-white" aria-hidden="true">▦</div>@endif
                    <div class="p-6"><p class="text-xs font-semibold uppercase tracking-widest text-accent">{{ $facility->category }}</p><h2 class="mt-2 font-display text-xl font-semibold">{{ $facility->name }}</h2><p class="mt-3 text-sm leading-6 text-muted">{{ $facility->description }}</p></div>
                </article>
            @endforeach
        </section>
    </div>
@endsection
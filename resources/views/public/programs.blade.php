@extends('layouts.public')

@section('title', 'Program Studi — Institut Teknologi Khatulistiwa')

@section('content')
    <div class="mx-auto max-w-7xl space-y-10 px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <x-public.section-title eyebrow="Pendidikan Tinggi" title="Program Studi" description="Pilih bidang ilmu dan kembangkan kompetensi teknologi untuk menjawab kebutuhan masa depan." level="h1" />
        <section class="grid gap-5 md:grid-cols-2">
            @foreach ($programs as $program)
                <article class="group rounded-2xl border border-line bg-panel p-6 transition hover:border-primary/40 hover:shadow-md sm:p-8">
                    <div class="flex items-start justify-between gap-4"><span class="grid h-12 w-12 place-items-center rounded-xl bg-primary-soft font-display text-2xl font-bold text-primary" aria-hidden="true">⌘</span>@if($program->accreditation)<span class="rounded bg-accent-soft px-3 py-1.5 text-xs font-semibold text-accent">Akreditasi {{ $program->accreditation }}</span>@endif</div>
                    <p class="mt-6 text-xs font-semibold uppercase tracking-widest text-muted">{{ $program->degree }}</p>
                    <h2 class="mt-2 font-display text-2xl font-bold group-hover:text-primary">{{ $program->name }}</h2>
                    <p class="mt-3 leading-7 text-muted">{{ $program->description }}</p>
                    <div class="mt-6 border-t border-line pt-4 text-sm text-muted">Program sarjana · Institut Teknologi Khatulistiwa</div>
                </article>
            @endforeach
        </section>
        <aside class="rounded-xl bg-primary p-7 text-white sm:flex sm:items-center sm:justify-between sm:gap-8"><div><h2 class="font-display text-xl font-bold">Temukan bidang yang sesuai dengan minatmu</h2><p class="mt-2 text-sm leading-6 text-primary-soft">Kenali kegiatan akademik, penelitian, dan kehidupan kampus di ITK.</p></div><a href="{{ route('facilities') }}" class="mt-5 inline-flex shrink-0 rounded-lg bg-white px-5 py-3 text-sm font-semibold text-primary hover:bg-primary-soft sm:mt-0">Jelajahi fasilitas kampus</a></aside>
    </div>
@endsection

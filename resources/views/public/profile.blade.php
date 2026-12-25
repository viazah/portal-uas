@extends('layouts.public')

@section('title', 'Profil Institut — Institut Teknologi Khatulistiwa')

@section('content')
    <div class="mx-auto max-w-7xl space-y-10 px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <x-public.section-title eyebrow="Tentang Kami" title="Profil Institut Teknologi Khatulistiwa" description="Tumbuh di jantung Kalimantan untuk mencetak insan teknologi yang unggul, berintegritas, dan berdampak bagi masyarakat." level="h1" />
        <section class="grid gap-8 rounded-2xl border border-line bg-panel p-6 sm:p-8 lg:grid-cols-5 lg:p-10">
            <div class="grid min-h-64 place-items-center rounded-xl bg-gradient-to-br from-primary to-slate-600 text-center text-white lg:col-span-2"><div><span class="text-6xl" aria-hidden="true">⌂</span><p class="mt-3 font-display text-xl font-bold">ITK · Balikpapan</p></div></div>
            <div class="space-y-4 lg:col-span-3"><span class="text-xs font-semibold uppercase tracking-widest text-accent">Mengenal ITK</span><h2 class="font-display text-2xl font-bold">Pendidikan, penelitian, dan inovasi untuk masa depan</h2><p class="leading-7 text-muted">Institut Teknologi Khatulistiwa merupakan perguruan tinggi yang berfokus pada pendidikan teknologi dan sains terapan. Berlokasi di Balikpapan, ITK mendorong pembelajaran yang dekat dengan tantangan pembangunan Kalimantan dan Indonesia.</p><p class="leading-7 text-muted">Melalui kolaborasi sivitas akademika, dunia usaha, dan masyarakat, ITK mengembangkan ilmu pengetahuan serta solusi teknologi yang berkelanjutan.</p></div>
        </section>
        <section class="rounded-xl border border-line bg-primary p-7 text-white sm:p-9">
            <span class="text-xs font-semibold uppercase tracking-widest text-accent">Arah Institusi</span>
            <h2 class="mt-3 font-display text-2xl font-bold">{{ $visionMission?->title ?? 'Visi dan Misi' }}</h2>
            @if ($visionMission?->content)
                <p class="mt-4 whitespace-pre-line leading-7 text-primary-soft">{{ $visionMission->content }}</p>
            @else
                <p class="mt-4 leading-7 text-primary-soft">Informasi visi dan misi belum tersedia.</p>
            @endif
        </section>
        <section class="rounded-2xl border border-line bg-soft p-7 sm:p-10"><x-public.section-title eyebrow="Nilai Institusi" title="Belajar dan berkarya dengan dampak" description="Kami percaya teknologi yang baik berangkat dari rasa ingin tahu, kolaborasi, dan kepedulian terhadap lingkungan sekitar." /><div class="mt-7 grid gap-4 sm:grid-cols-3"><div class="rounded-xl bg-panel p-5"><h3 class="font-display font-semibold text-primary">Unggul</h3><p class="mt-2 text-sm leading-6 text-muted">Menjaga mutu dalam pendidikan dan karya ilmiah.</p></div><div class="rounded-xl bg-panel p-5"><h3 class="font-display font-semibold text-primary">Kolaboratif</h3><p class="mt-2 text-sm leading-6 text-muted">Membuka ruang kerja lintas disiplin dan kemitraan.</p></div><div class="rounded-xl bg-panel p-5"><h3 class="font-display font-semibold text-primary">Berdampak</h3><p class="mt-2 text-sm leading-6 text-muted">Menghadirkan solusi untuk kebutuhan masyarakat.</p></div></div></section>
    </div>
@endsection

@extends('layouts.public')

@section('title', 'Direktori Peneliti — Institut Teknologi Khatulistiwa')

@section('content')
    <div class="mx-auto max-w-7xl space-y-8 px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <x-public.section-title eyebrow="Sivitas Akademika" title="Direktori Peneliti" description="Kenali dosen dan peneliti ITK, bidang keahlian, serta karya ilmiah yang mereka hasilkan." level="h1" />
        <div class="flex items-center justify-between border-b border-line pb-4"><h2 class="font-display text-xl font-bold">Peneliti kami</h2><span class="text-sm text-muted">{{ count($researchers) }} profil</span></div>
        <section class="grid gap-5 md:grid-cols-2 lg:grid-cols-3" aria-label="Daftar peneliti ITK">
            @foreach ($researchers as $researcher)<x-public.researcher-card :researcher="$researcher" />@endforeach
        </section>
    </div>
@endsection

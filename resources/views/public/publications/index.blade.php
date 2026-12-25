@extends('layouts.public')

@section('title', 'Publikasi dan Riset — Institut Teknologi Khatulistiwa')

@section('content')
    <div class="mx-auto max-w-7xl space-y-8 px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <x-public.section-title eyebrow="Repositori Karya Ilmiah" title="Publikasi dan Riset" description="Telusuri artikel jurnal, prosiding konferensi, buku, dan karya penelitian sivitas akademika Institut Teknologi Khatulistiwa." level="h1" />
        <form method="GET" action="{{ route('publications.index') }}" aria-label="Pencarian dan filter publikasi" class="rounded-xl border border-line bg-panel p-5 sm:p-6">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12 md:items-end">
                <label class="flex flex-col gap-2 md:col-span-5"><span class="text-sm font-semibold">Kata kunci pencarian</span><input name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Cari judul, abstrak, penulis, atau peneliti..." class="w-full rounded-lg border border-line bg-soft px-3 py-2.5 text-sm"></label>
                <label class="flex flex-col gap-2 md:col-span-2"><span class="text-sm font-semibold">Tahun</span><select name="year" class="w-full rounded-lg border border-line bg-soft px-3 py-2.5 text-sm"><option value="">Semua Tahun</option>@foreach ($years as $year)<option value="{{ $year }}" @selected(($filters['year'] ?? '') == $year)>{{ $year }}</option>@endforeach</select></label>
                <label class="flex flex-col gap-2 md:col-span-2"><span class="text-sm font-semibold">Jenis</span><select name="type" class="w-full rounded-lg border border-line bg-soft px-3 py-2.5 text-sm"><option value="">Semua Jenis</option>@foreach (['jurnal' => 'Jurnal', 'prosiding' => 'Prosiding', 'buku' => 'Buku', 'lainnya' => 'Lainnya'] as $type => $label)<option value="{{ $type }}" @selected(($filters['type'] ?? '') === $type)>{{ $label }}</option>@endforeach</select></label>
                <label class="flex flex-col gap-2 md:col-span-3"><span class="text-sm font-semibold">Program Studi</span><select name="program" class="w-full rounded-lg border border-line bg-soft px-3 py-2.5 text-sm"><option value="">Semua Program Studi</option>@foreach ($programs as $program)<option value="{{ $program->id }}" @selected(($filters['program'] ?? '') == $program->id)>{{ $program->name }}</option>@endforeach</select></label>
            </div>
            <div class="mt-4 flex flex-wrap gap-3"><button class="rounded-lg bg-primary px-5 py-2.5 text-sm font-semibold text-white">Terapkan filter</button><a href="{{ route('publications.index') }}" class="rounded-lg border border-line px-5 py-2.5 text-sm font-semibold text-primary">Bersihkan</a></div>
        </form>
        <div class="flex flex-wrap items-center justify-between gap-2 text-sm text-muted"><p>Menampilkan {{ $publications->total() }} publikasi</p><span>Diurutkan: Terbaru</span></div>
        <section class="grid gap-4" aria-label="Daftar publikasi ilmiah">
            @forelse ($publications as $publication)<x-public.publication-card :publication="$publication" />@empty<p class="rounded-xl border border-line bg-panel p-6 text-sm text-muted">Tidak ada publikasi yang sesuai pencarian.</p>@endforelse
        </section>
        @if ($publications->hasPages())<nav aria-label="Paginasi daftar publikasi" class="border-t border-line pt-5">{{ $publications->links() }}</nav>@endif
    </div>
@endsection

@extends('layouts.public')

@section('title', 'Beranda — Institut Teknologi Khatulistiwa')

@section('content')
    <section class="relative overflow-hidden bg-primary text-white" aria-label="Sorotan utama kampus" x-data="{ active: 0, slides: @js(range(0, max($slides->count() - 1, 0))), next() { if (this.slides.length) this.active = (this.active + 1) % this.slides.length }, previous() { if (this.slides.length) this.active = (this.active + this.slides.length - 1) % this.slides.length } }">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_80%_20%,rgba(242,100,17,0.35),transparent_35%),linear-gradient(135deg,#0F294A_0%,#173F68_55%,#0F294A_100%)]"></div>
        <div class="absolute -right-20 top-12 h-80 w-80 rounded-full border border-white/10 sm:right-10 sm:h-[30rem] sm:w-[30rem]"></div>
        <div class="relative mx-auto flex min-h-[440px] max-w-7xl items-center px-4 py-16 sm:px-6 lg:px-8">
            <div class="w-full max-w-2xl pb-10">
                @forelse ($slides as $index => $slide)
                    <article x-cloak x-show="active === {{ $index }}" x-transition class="space-y-5">
                        @if ($slide->image && rescue(fn () => \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->exists($slide->image), false))<img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($slide->image) }}" alt="" class="absolute inset-0 -z-0 h-full w-full object-cover opacity-25">@endif
                        <span class="inline-flex rounded bg-accent px-3 py-1.5 text-xs font-bold uppercase tracking-wide text-white">Sorotan kampus</span>
                        <h1 class="relative font-display text-4xl font-bold leading-tight sm:text-5xl">{{ $slide->title }}</h1>
                        @if ($slide->subtitle)<p class="relative max-w-xl text-base leading-7 text-primary-soft sm:text-lg">{{ $slide->subtitle }}</p>@endif
                        @if ($slide->link_url)<a href="{{ $slide->link_url }}" class="relative inline-flex rounded-lg bg-accent px-5 py-3 text-sm font-semibold text-white transition hover:opacity-90">Selengkapnya →</a>@endif
                    </article>
                @empty
                    <div class="space-y-4"><h1 class="font-display text-4xl font-bold sm:text-5xl">Selamat datang di Portal Institut Teknologi</h1><p class="text-primary-soft">Informasi resmi kampus, pendidikan, dan riset.</p></div>
                @endforelse
            </div>
            @if ($slides->count() > 1)
                <div class="absolute bottom-6 left-4 right-4 flex items-center justify-between sm:left-6 sm:right-6 lg:left-8 lg:right-8">
                    <div class="flex items-center gap-2" aria-label="Pilih slide">
                        <template x-for="(slide, index) in slides" :key="index"><button type="button" @click="active = index" :aria-label="`Tampilkan slide ${index + 1}`" :aria-current="active === index ? 'true' : 'false'" :class="active === index ? 'w-8 bg-accent' : 'w-3 bg-white/50 hover:bg-white'" class="h-2 rounded-full transition-all"></button></template>
                    </div>
                    <div class="flex gap-2"><button type="button" @click="previous()" aria-label="Slide sebelumnya" class="grid h-10 w-10 place-items-center rounded-lg border border-white/30 bg-white/10 text-xl hover:bg-white/20">‹</button><button type="button" @click="next()" aria-label="Slide berikutnya" class="grid h-10 w-10 place-items-center rounded-lg border border-white/30 bg-white/10 text-xl hover:bg-white/20">›</button></div>
                </div>
            @endif
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-14">
        <div class="grid items-center gap-8 rounded-2xl border border-line bg-panel p-6 sm:p-8 md:grid-cols-12 lg:p-10">
            <div class="md:col-span-4"><div class="grid h-64 place-items-center rounded-xl bg-gradient-to-br from-primary via-slate-700 to-accent/80 text-center text-white"><div><span class="text-5xl" aria-hidden="true">✦</span><p class="mt-3 text-sm font-semibold">Sambutan pimpinan</p></div></div></div>
            <div class="space-y-4 md:col-span-8">
                <x-public.section-title eyebrow="Sambutan Pimpinan" :title="$welcome?->title ?? 'Sambutan pimpinan'" />
                @if ($welcome?->content)<p class="max-w-prose whitespace-pre-line text-base leading-7 text-muted">{{ $welcome->content }}</p>@else<p class="text-muted">Sambutan pimpinan belum tersedia.</p>@endif
            </div>
        </div>
    </section>

    <section class="border-y border-line bg-soft py-12 lg:py-14">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="space-y-6 lg:col-span-8"><div class="flex items-end justify-between gap-4"><x-public.section-title eyebrow="Kabar Kampus" title="Berita terbaru" /><a href="{{ route('news.index') }}" class="shrink-0 text-sm font-semibold text-primary hover:text-accent">Semua berita →</a></div>
                <div class="grid gap-5 md:grid-cols-2">@forelse ($news as $article)<x-public.news-card :article="$article" />@empty<p class="text-muted">Belum ada berita yang diterbitkan.</p>@endforelse</div>
            </div>
            <div class="space-y-6 lg:col-span-4"><div class="flex items-end justify-between gap-4"><x-public.section-title eyebrow="Informasi Resmi" title="Pengumuman" /><a href="{{ route('news.index') }}" class="shrink-0 text-sm font-semibold text-primary hover:text-accent">Semua →</a></div>
                <div class="divide-y divide-line overflow-hidden rounded-xl border border-line bg-panel">
                    @forelse ($announcements as $announcement)<a href="{{ route('news.show', $announcement['slug']) }}" class="block p-4 transition hover:bg-soft"><span class="flex items-center gap-2 text-xs text-muted"><span class="h-2 w-2 rounded-full bg-accent"></span>{{ $announcement['date'] }}</span><h3 class="mt-2 font-display text-sm font-semibold leading-snug">{{ $announcement['title'] }}</h3></a>@empty<p class="p-4 text-sm text-muted">Belum ada pengumuman.</p>@endforelse
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl space-y-6 px-4 py-12 sm:px-6 lg:px-8 lg:py-14">
        <div class="flex items-end justify-between gap-4"><x-public.section-title eyebrow="Repositori Ilmiah" title="Publikasi terbaru" /><a href="{{ route('publications.index') }}" class="shrink-0 text-sm font-semibold text-primary hover:text-accent">Cari semua publikasi →</a></div>
        <div class="grid gap-5 md:grid-cols-2">@forelse ($publications as $publication)<x-public.publication-card :publication="$publication" />@empty<p class="text-muted">Belum ada publikasi yang diterbitkan.</p>@endforelse</div>
    </section>

    <section class="border-y border-line bg-soft py-12 lg:py-14"><div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-4"><x-public.section-title eyebrow="Pendidikan Tinggi" title="Program studi unggulan" /><a href="{{ route('programs') }}" class="shrink-0 text-sm font-semibold text-primary hover:text-accent">Semua program →</a></div>
        <div class="grid gap-5 md:grid-cols-3">@forelse ($programs as $program)<article class="rounded-xl border border-line bg-panel p-6"><span class="grid h-11 w-11 place-items-center rounded-lg bg-primary-soft font-display text-xl font-bold text-primary" aria-hidden="true">⌘</span><p class="mt-5 text-xs font-semibold uppercase tracking-wide text-accent">{{ $program->degree }}@if($program->accreditation) · Akreditasi {{ $program->accreditation }}@endif</p><h3 class="mt-2 font-display text-lg font-semibold">{{ $program->name }}</h3><p class="mt-2 text-sm leading-6 text-muted">{{ $program->description }}</p></article>@empty<p class="text-muted">Belum ada program studi.</p>@endforelse</div>
    </div></section>

    <section class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-14">
        <div class="space-y-6"><x-public.section-title eyebrow="Sarana Riset" title="Fasilitas kampus" />
            @forelse ($facilities as $facility)<article class="overflow-hidden rounded-xl border border-line bg-panel">@if($facility->image && rescue(fn () => \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->exists($facility->image), false))<img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($facility->image) }}" alt="{{ $facility->name }}" class="h-44 w-full object-cover">@else<div class="grid h-44 place-items-center bg-gradient-to-br from-sky-900 via-primary to-slate-600 text-5xl text-white" aria-hidden="true">▦</div>@endif<div class="p-5"><h3 class="font-display text-lg font-semibold">{{ $facility->name }}</h3><p class="mt-2 text-sm leading-6 text-muted">{{ $facility->description }}</p><a href="{{ route('facilities') }}" class="mt-4 inline-block text-sm font-semibold text-primary hover:text-accent">Jelajahi fasilitas →</a></div></article>@empty<p class="text-muted">Belum ada fasilitas yang ditampilkan.</p>@endforelse
        </div>
        <div class="space-y-6"><x-public.section-title eyebrow="Suara Mitra & Alumni" title="Cerita dari komunitas ITK" /><div class="space-y-4">
            @forelse ($testimonials as $testimonial)<blockquote class="rounded-xl border border-line bg-panel p-6"><p class="leading-7 text-muted">“{{ $testimonial->quote }}”</p><footer class="mt-4 flex items-center gap-3 border-t border-line pt-4">@if($testimonial->photo && rescue(fn () => \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->exists($testimonial->photo), false))<img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($testimonial->photo) }}" alt="" class="h-11 w-11 rounded-full object-cover">@endif<div><p class="font-display font-semibold text-primary">{{ $testimonial->name }}</p><p class="text-sm text-muted">{{ $testimonial->role }}</p></div></footer></blockquote>@empty<p class="text-muted">Belum ada testimoni yang diterbitkan.</p>@endforelse
        </div></div>
    </section>
@endsection
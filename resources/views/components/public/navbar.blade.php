<header class="sticky top-0 z-40 border-b border-line bg-panel/95 backdrop-blur">
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8" x-data="{ menuOpen: false }">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3" aria-label="Institut Teknologi Khatulistiwa, beranda">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-primary text-xl text-white" aria-hidden="true">⌂</span>
            <span class="flex min-w-0 flex-col">
                <span class="truncate font-display text-sm font-bold text-primary sm:text-base">Institut Teknologi Khatulistiwa</span>
                <span class="text-[10px] uppercase tracking-wider text-muted sm:text-xs">Portal Akademik &amp; Riset</span>
            </span>
        </a>

        <nav aria-label="Navigasi utama" class="hidden items-center gap-4 lg:flex xl:gap-5">
            @foreach ([['home', 'Beranda'], ['profile', 'Profil'], ['programs', 'Program Studi'], ['facilities', 'Fasilitas'], ['news.index', 'Berita'], ['publications.index', 'Publikasi'], ['researchers.index', 'Peneliti']] as [$routeName, $label])
                <a href="{{ route($routeName) }}" @class([
                    'border-b-2 py-2 text-sm font-semibold transition-colors hover:text-primary',
                    'border-accent text-primary' => request()->routeIs($routeName) || ($routeName === 'news.index' && request()->routeIs('news.show')) || ($routeName === 'publications.index' && request()->routeIs('publications.show')) || ($routeName === 'researchers.index' && request()->routeIs('researchers.show')),
                    'border-transparent text-muted' => !(request()->routeIs($routeName) || ($routeName === 'news.index' && request()->routeIs('news.show')) || ($routeName === 'publications.index' && request()->routeIs('publications.show')) || ($routeName === 'researchers.index' && request()->routeIs('researchers.show'))),
                ])>{{ $label }}</a>
            @endforeach
        </nav>

        <div class="hidden lg:block">
            <a href="{{ route('publications.index') }}" class="inline-flex items-center justify-center rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary/90">Jelajahi Riset</a>
        </div>

        <button type="button" class="grid h-10 w-10 shrink-0 place-items-center rounded-lg border border-line text-primary lg:hidden" @click="menuOpen = !menuOpen" :aria-expanded="menuOpen.toString()" aria-controls="mobile-navigation" aria-label="Buka menu navigasi">
            <span class="text-xl" x-text="menuOpen ? '×' : '☰'" aria-hidden="true"></span>
        </button>

        <nav id="mobile-navigation" x-cloak x-show="menuOpen" x-transition class="absolute inset-x-0 top-full border-b border-line bg-panel px-4 py-3 shadow-lg lg:hidden" aria-label="Navigasi seluler">
            <div class="mx-auto flex max-w-7xl flex-col">
                @foreach ([['home', 'Beranda'], ['profile', 'Profil'], ['programs', 'Program Studi'], ['facilities', 'Fasilitas'], ['news.index', 'Berita'], ['publications.index', 'Publikasi'], ['researchers.index', 'Peneliti']] as [$routeName, $label])
                    <a href="{{ route($routeName) }}" class="rounded-lg px-3 py-3 text-sm font-semibold text-ink hover:bg-soft hover:text-primary" @click="menuOpen = false">{{ $label }}</a>
                @endforeach
            </div>
        </nav>
    </div>
</header>

<footer class="bg-primary text-white">
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-4 py-12 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
        <div>
            <a href="{{ route('home') }}" class="font-display text-lg font-bold">Institut Teknologi Khatulistiwa</a>
            <p class="mt-3 max-w-xs text-sm leading-6 text-primary-soft">Jl. Soekarno-Hatta Km. 15, Karang Joang, Balikpapan 76127, Kalimantan Timur.</p>
        </div>
        <div>
            <h2 class="font-display font-semibold text-accent">Sistem Informasi</h2>
            <ul class="mt-3 space-y-2 text-sm text-primary-soft">
                @forelse ($siteLinks as $siteLink)
                    <li><a href="{{ $siteLink->url }}" class="hover:text-white">{{ $siteLink->label }}</a></li>
                @empty
                    <li class="text-primary-soft">Tautan sistem informasi belum tersedia.</li>
                @endforelse
            </ul>
        </div>
        <div>
            <h2 class="font-display font-semibold text-accent">Navigasi Portal</h2>
            <ul class="mt-3 space-y-2 text-sm text-primary-soft">
                <li><a href="{{ route('news.index') }}" class="hover:text-white">Berita &amp; Pengumuman</a></li>
                <li><a href="{{ route('publications.index') }}" class="hover:text-white">Publikasi dan Riset</a></li>
                <li><a href="{{ route('researchers.index') }}" class="hover:text-white">Direktori Peneliti</a></li>
                <li><a href="{{ route('programs') }}" class="hover:text-white">Program Studi</a></li>
            </ul>
        </div>
        <div>
            <h2 class="font-display font-semibold text-accent">Kontak Resmi</h2>
            <p class="mt-3 text-sm leading-6 text-primary-soft">Telepon: (0542) 8530-800<br>Surel: humas@itk.ac.id</p>
        </div>
    </div>
    <div class="border-t border-white/15">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-4 text-xs text-primary-soft sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <span>© 2026 Institut Teknologi Khatulistiwa. Hak Cipta Dilindungi.</span>
            <span>Akreditasi Institusi: Unggul (BAN-PT)</span>
        </div>
    </div>
</footer>

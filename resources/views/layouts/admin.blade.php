<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') · Portal Institut Teknologi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    @php
        $adminLinks = [
            ['Dashboard', 'admin.dashboard'],
            ['Hero slider', 'admin.hero-slides.index'],
            ['Sambutan', 'admin.sambutan.index'],
            ['Visi dan misi', 'admin.visi-misi.index'],
            ['Berita', 'admin.berita.index'],
            ['Pengumuman', 'admin.pengumuman.index'],
            ['Program studi', 'admin.program-studi.index'],
            ['Fasilitas', 'admin.fasilitas.index'],
            ['Testimoni', 'admin.testimoni.index'],
            ['Tautan', 'admin.tautan.index'],
            ['Pengguna', 'admin.users.index'],
            ['Peneliti', 'admin.peneliti.index'],
        ];
        $editorLinks = [
            ['Dashboard', 'admin.dashboard'],
            ['Berita', 'admin.berita.index'],
            ['Pengumuman', 'admin.pengumuman.index'],
            ['Publikasi', 'admin.publikasi.index'],
        ];
        $links = auth()->user()->role === 'admin' ? $adminLinks : $editorLinks;
    @endphp
    <div class="min-h-screen lg:flex">
        <aside class="bg-[#0F294A] text-white lg:flex lg:w-64 lg:shrink-0 lg:flex-col lg:justify-between">
            <div class="p-5">
                <a href="{{ route('home') }}" class="flex items-center gap-3 border-b border-white/20 pb-5">
                    <span class="grid h-10 w-10 place-items-center rounded bg-[#F26411] text-xl font-bold">ITK</span>
                    <span><strong class="block font-semibold">ITK Admin</strong><small class="text-blue-100">Portal institusi</small></span>
                </a>
                <nav class="mt-5 grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-1" aria-label="Menu admin">
                    @foreach ($links as [$label, $routeName])
                        <a href="{{ route($routeName) }}" @class([
                            'rounded px-3 py-2.5 text-sm font-semibold transition hover:bg-white/10',
                            'bg-[#C2410C] text-white' => request()->routeIs($routeName),
                            'text-blue-100' => ! request()->routeIs($routeName),
                        ])>{{ $label }}</a>
                    @endforeach
                </nav>
            </div>
            <div class="hidden border-t border-white/20 p-5 lg:block">
                <p class="font-semibold">{{ auth()->user()->name }}</p>
                <p class="mb-4 text-sm text-blue-100">{{ ucfirst(auth()->user()->role) }}</p>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-sm font-semibold text-orange-300 hover:underline">Keluar</button></form>
            </div>
        </aside>
        <div class="min-w-0 flex-1">
            <header class="flex min-h-16 items-center justify-between gap-4 border-b border-slate-200 bg-white px-5 py-3 sm:px-8">
                <h1 class="font-display text-lg font-semibold">@yield('heading', 'Dashboard Admin')</h1>
                <a href="{{ route('home') }}" class="text-sm font-semibold text-blue-900 hover:underline">Lihat situs ↗</a>
            </header>
            <main class="mx-auto max-w-7xl p-5 sm:p-8">
                @if (session('status'))<div role="status" class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>@endif
                @yield('content')
            </main>
            <div class="border-t border-slate-200 p-5 lg:hidden">
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-sm font-semibold text-blue-900">Keluar ({{ auth()->user()->name }})</button></form>
            </div>
        </div>
    </div>
</body>
</html>

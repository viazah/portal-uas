<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0F294A">
    <title>@yield('title', 'Institut Teknologi Khatulistiwa')</title>
    <meta name="description" content="Portal resmi akademik, berita, publikasi, dan riset Institut Teknologi Khatulistiwa.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface font-body text-ink antialiased">
    <div class="flex min-h-screen flex-col">
        <x-public.navbar />
        <main class="flex-1">
            @yield('content')
        </main>
        <x-public.footer />
    </div>
</body>
</html>

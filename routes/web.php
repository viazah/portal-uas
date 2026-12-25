<?php

use App\Http\Controllers\AdminContentController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PublicPageController;
use App\Models\Facility;
use App\Models\Post;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::controller(PublicPageController::class)->group(function (): void {
    Route::get('/', 'home')->name('home');
    Route::get('/profil', 'profile')->name('profile');
    Route::get('/program-studi', 'programs')->name('programs');
    Route::get('/fasilitas', 'facilities')->name('facilities');
    Route::get('/berita', 'news')->name('news.index');
    Route::get('/berita/{slug}', 'newsDetail')->name('news.show');
    Route::get('/publikasi', 'publications')->name('publications.index');
    Route::get('/publikasi/{slug}', 'publicationDetail')->name('publications.show');
    Route::get('/peneliti', 'researchers')->name('researchers.index');
    Route::get('/peneliti/{slug}', 'researcherProfile')->name('researchers.show');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::prefix('admin')->name('admin.')->group(function (): void {
        Route::get('/', function () {
            $modules = [];
            foreach (config('admin.modules') as $key => $module) {
                if (auth()->user()->role === 'admin' || in_array($key, ['berita', 'pengumuman'], true)) {
                    $route = match ($key) {
                        'hero-slider' => 'hero-slides',
                        'pengguna' => 'users',
                        default => $key,
                    };
                    $modules[$module['title']] = route('admin.'.$route.'.index');
                }
            }

            // Publikasi adalah satu-satunya modul khusus tambahan yang dapat dikelola editor.
            $modules['Publikasi'] = route('admin.publikasi.index');
            if (auth()->user()->role === 'admin') {
                $modules['Peneliti'] = route('admin.peneliti.index');
            }

            $stats = [
                'Berita & pengumuman' => Post::count(),
                'Publikasi' => Publication::count(),
                'Fasilitas' => Facility::count(),
                'Pengguna' => auth()->user()->role === 'admin' ? User::count() : 0,
            ];

            return view('admin.dashboard', compact('modules', 'stats'));
        })->name('dashboard');

        $paths = [
            'hero-slides' => ['module' => 'hero-slider', 'route' => 'hero-slides'],
            'sambutan' => ['module' => 'sambutan', 'route' => 'sambutan'],
            'visi-misi' => ['module' => 'visi-misi', 'route' => 'visi-misi'],
            'berita' => ['module' => 'berita', 'route' => 'berita'],
            'pengumuman' => ['module' => 'pengumuman', 'route' => 'pengumuman'],
            'program-studi' => ['module' => 'program-studi', 'route' => 'program-studi'],
            'fasilitas' => ['module' => 'fasilitas', 'route' => 'fasilitas'],
            'testimoni' => ['module' => 'testimoni', 'route' => 'testimoni'],
            'tautan' => ['module' => 'tautan', 'route' => 'tautan'],
            'users' => ['module' => 'pengguna', 'route' => 'users'],
            'peneliti' => ['module' => 'peneliti', 'route' => 'peneliti'],
            'publikasi' => ['module' => 'publikasi', 'route' => 'publikasi'],
        ];

        foreach ($paths as $path => $config) {
            $controller = AdminContentController::class;
            Route::get('/'.$path, [$controller, 'index'])->defaults('module', $config['module'])->defaults('route_name', 'admin.'.$config['route'])->name($config['route'].'.index');
            Route::get('/'.$path.'/create', [$controller, 'create'])->defaults('module', $config['module'])->defaults('route_name', 'admin.'.$config['route'])->name($config['route'].'.create');
            Route::post('/'.$path, [$controller, 'store'])->defaults('module', $config['module'])->defaults('route_name', 'admin.'.$config['route'])->name($config['route'].'.store');
            Route::get('/'.$path.'/{record}/edit', [$controller, 'edit'])->whereNumber('record')->defaults('module', $config['module'])->defaults('route_name', 'admin.'.$config['route'])->name($config['route'].'.edit');
            Route::put('/'.$path.'/{record}', [$controller, 'update'])->whereNumber('record')->defaults('module', $config['module'])->defaults('route_name', 'admin.'.$config['route'])->name($config['route'].'.update');
            Route::delete('/'.$path.'/{record}', [$controller, 'destroy'])->whereNumber('record')->defaults('module', $config['module'])->defaults('route_name', 'admin.'.$config['route'])->name($config['route'].'.destroy');
        }

    });
});

<?php

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;

return [
    'modules' => [
        'hero-slider' => [
            'title' => 'Hero slider', 'model' => HeroSlide::class, 'search' => ['title', 'subtitle'],
            'fields' => [
                'title' => ['label' => 'Judul', 'type' => 'text', 'rules' => 'required|string|max:255'],
                'subtitle' => ['label' => 'Subjudul', 'type' => 'textarea', 'rules' => 'nullable|string|max:2000'],
                'image' => ['label' => 'Gambar', 'type' => 'image', 'rules' => 'required|image|max:5120'],
                'link_url' => ['label' => 'Tautan tombol', 'type' => 'url', 'rules' => 'nullable|url|max:2048'],
                'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'rules' => 'required|integer|min:0'],
                'is_active' => ['label' => 'Aktif', 'type' => 'checkbox', 'rules' => 'boolean'],
            ], 'searchable' => ['title', 'subtitle'], 'status' => 'is_active', 'image' => 'image',
        ],
        'sambutan' => [
            'title' => 'Sambutan pimpinan', 'model' => Page::class, 'scope_slug' => 'sambutan-rektor',
            'fixed_slug' => 'sambutan-rektor', 'search' => ['title', 'content'],
            'fields' => [
                'title' => ['label' => 'Judul', 'type' => 'text', 'rules' => 'required|string|max:255'],
                'content' => ['label' => 'Isi sambutan', 'type' => 'textarea', 'rules' => 'required|string'],
                'is_published' => ['label' => 'Tampilkan di situs', 'type' => 'checkbox', 'rules' => 'boolean'],
            ], 'searchable' => ['title', 'content'], 'status' => 'is_published',
        ],
        'visi-misi' => [
            'title' => 'Visi dan misi', 'model' => Page::class, 'scope_slug' => 'visi-misi',
            'fixed_slug' => 'visi-misi', 'search' => ['title', 'content'],
            'fields' => [
                'title' => ['label' => 'Judul', 'type' => 'text', 'rules' => 'required|string|max:255'],
                'content' => ['label' => 'Isi visi dan misi', 'type' => 'textarea', 'rules' => 'required|string'],
                'is_published' => ['label' => 'Tampilkan di situs', 'type' => 'checkbox', 'rules' => 'boolean'],
            ], 'searchable' => ['title', 'content'], 'status' => 'is_published',
        ],
        'berita' => [
            'title' => 'Berita', 'model' => Post::class, 'scope_type' => 'news', 'fixed_type' => 'news', 'slug_from' => 'title',
            'search' => ['title', 'category', 'excerpt', 'body'],
            'fields' => [
                'title' => ['label' => 'Judul', 'type' => 'text', 'rules' => 'required|string|max:255'],
                'category' => ['label' => 'Kategori', 'type' => 'text', 'rules' => 'required|string|max:100'],
                'excerpt' => ['label' => 'Ringkasan', 'type' => 'textarea', 'rules' => 'nullable|string|max:1000'],
                'body' => ['label' => 'Isi berita', 'type' => 'textarea', 'rules' => 'required|string'],
                'image' => ['label' => 'Gambar', 'type' => 'image', 'rules' => 'nullable|image|max:5120'],
                'is_published' => ['label' => 'Terbitkan', 'type' => 'checkbox', 'rules' => 'boolean'],
            ], 'searchable' => ['title', 'category', 'excerpt', 'body'], 'status' => 'is_published', 'image' => 'image',
        ],
        'pengumuman' => [
            'title' => 'Pengumuman', 'model' => Post::class, 'scope_type' => 'announcement', 'fixed_type' => 'announcement', 'slug_from' => 'title',
            'search' => ['title', 'category', 'excerpt', 'body'],
            'fields' => [
                'title' => ['label' => 'Judul', 'type' => 'text', 'rules' => 'required|string|max:255'],
                'category' => ['label' => 'Kategori', 'type' => 'text', 'rules' => 'required|string|max:100'],
                'excerpt' => ['label' => 'Ringkasan', 'type' => 'textarea', 'rules' => 'nullable|string|max:1000'],
                'body' => ['label' => 'Isi pengumuman', 'type' => 'textarea', 'rules' => 'required|string'],
                'image' => ['label' => 'Gambar', 'type' => 'image', 'rules' => 'nullable|image|max:5120'],
                'is_published' => ['label' => 'Terbitkan', 'type' => 'checkbox', 'rules' => 'boolean'],
            ], 'searchable' => ['title', 'category', 'excerpt', 'body'], 'status' => 'is_published', 'image' => 'image',
        ],
        'program-studi' => [
            'title' => 'Program studi', 'model' => StudyProgram::class, 'search' => ['name', 'degree', 'accreditation', 'description'],
            'fields' => [
                'name' => ['label' => 'Nama program studi', 'type' => 'text', 'rules' => 'required|string|max:255'],
                'degree' => ['label' => 'Jenjang', 'type' => 'text', 'rules' => 'nullable|string|max:50'],
                'accreditation' => ['label' => 'Akreditasi', 'type' => 'text', 'rules' => 'nullable|string|max:100'],
                'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|string'],
            ], 'searchable' => ['name', 'degree', 'accreditation', 'description'], 'slug_from' => 'name',
        ],
        'fasilitas' => [
            'title' => 'Fasilitas', 'model' => Facility::class, 'search' => ['name', 'category', 'description'],
            'fields' => [
                'name' => ['label' => 'Nama fasilitas', 'type' => 'text', 'rules' => 'required|string|max:255'],
                'category' => ['label' => 'Kategori', 'type' => 'text', 'rules' => 'nullable|string|max:100'],
                'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|string'],
                'image' => ['label' => 'Gambar', 'type' => 'image', 'rules' => 'nullable|image|max:5120'],
                'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'rules' => 'required|integer|min:0'],
                'is_published' => ['label' => 'Tampilkan di situs', 'type' => 'checkbox', 'rules' => 'boolean'],
            ], 'searchable' => ['name', 'category', 'description'], 'status' => 'is_published', 'slug_from' => 'name', 'image' => 'image',
        ],
        'testimoni' => [
            'title' => 'Testimoni', 'model' => Testimonial::class, 'search' => ['name', 'role', 'quote'],
            'fields' => [
                'name' => ['label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:255'],
                'role' => ['label' => 'Peran', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                'quote' => ['label' => 'Testimoni', 'type' => 'textarea', 'rules' => 'required|string'],
                'photo' => ['label' => 'Foto', 'type' => 'image', 'rules' => 'nullable|image|max:5120'],
                'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'rules' => 'required|integer|min:0'],
                'is_published' => ['label' => 'Tampilkan di situs', 'type' => 'checkbox', 'rules' => 'boolean'],
            ], 'searchable' => ['name', 'role', 'quote'], 'status' => 'is_published', 'image' => 'photo',
        ],
        'tautan' => [
            'title' => 'Tautan situs', 'model' => SiteLink::class, 'search' => ['label', 'url', 'group_name'],
            'fields' => [
                'label' => ['label' => 'Nama tautan', 'type' => 'text', 'rules' => 'required|string|max:255'],
                'url' => ['label' => 'URL', 'type' => 'url', 'rules' => 'required|url|max:2048'],
                'group_name' => ['label' => 'Kelompok', 'type' => 'text', 'rules' => 'nullable|string|max:100'],
                'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'rules' => 'required|integer|min:0'],
                'is_active' => ['label' => 'Aktif', 'type' => 'checkbox', 'rules' => 'boolean'],
            ], 'searchable' => ['label', 'url', 'group_name'], 'status' => 'is_active',
        ],
        'peneliti' => [
            'title' => 'Peneliti dan dosen', 'model' => Researcher::class,
            'with' => ['studyProgram'], 'search' => ['name', 'nidn', 'position', 'email'],
            'list_fields' => [
                ['name' => 'name', 'label' => 'Nama'],
                ['name' => 'studyProgram.name', 'label' => 'Program studi'],
                ['name' => 'nidn', 'label' => 'NIDN'],
            ],
            'fields' => [
                'study_program_id' => ['label' => 'Program studi', 'type' => 'select', 'options_source' => 'study_programs', 'rules' => 'required|integer|exists:study_programs,id'],
                'name' => ['label' => 'Nama lengkap', 'type' => 'text', 'rules' => 'required|string|max:255'],
                'nidn' => ['label' => 'NIDN', 'type' => 'text', 'rules' => 'nullable|string|max:20|unique:researchers,nidn'],
                'position' => ['label' => 'Jabatan akademik', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                'email' => ['label' => 'Email', 'type' => 'email', 'rules' => 'nullable|email|max:255'],
                'photo' => ['label' => 'Foto', 'type' => 'image', 'rules' => 'nullable|image|max:5120'],
                'bio' => ['label' => 'Biografi', 'type' => 'textarea', 'rules' => 'nullable|string'],
                'research_interests' => ['label' => 'Bidang riset (satu per baris)', 'type' => 'textarea', 'rules' => 'nullable|string'],
            ],
            'searchable' => ['name', 'nidn', 'position', 'email'], 'slug_from' => 'name', 'image' => 'photo',
        ],
        'publikasi' => [
            'title' => 'Publikasi', 'model' => Publication::class,
            'with' => ['researcher'], 'search' => ['title', 'authors', 'type'],
            'list_fields' => [
                ['name' => 'title', 'label' => 'Judul'],
                ['name' => 'researcher.name', 'label' => 'Peneliti'],
                ['name' => 'type', 'label' => 'Jenis'],
                ['name' => 'published_year', 'label' => 'Tahun'],
            ],
            'fields' => [
                'researcher_id' => ['label' => 'Peneliti', 'type' => 'select', 'options_source' => 'researchers', 'rules' => 'required|integer|exists:researchers,id'],
                'title' => ['label' => 'Judul publikasi', 'type' => 'text', 'rules' => 'required|string|max:255'],
                'authors' => ['label' => 'Penulis', 'type' => 'textarea', 'rules' => 'required|string'],
                'type' => ['label' => 'Jenis', 'type' => 'select', 'options' => ['jurnal' => 'Jurnal', 'prosiding' => 'Prosiding', 'buku' => 'Buku', 'lainnya' => 'Lainnya'], 'rules' => 'required|in:jurnal,prosiding,buku,lainnya'],
                'abstract' => ['label' => 'Abstrak', 'type' => 'textarea', 'rules' => 'nullable|string'],
                'published_year' => ['label' => 'Tahun terbit', 'type' => 'number', 'rules' => 'required|integer|min:1900|max:2100'],
                'venue' => ['label' => 'Tempat terbit', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                'doi_url' => ['label' => 'Tautan DOI atau sumber', 'type' => 'url', 'rules' => 'nullable|url|max:2048'],
                'is_published' => ['label' => 'Terbitkan ke publik', 'type' => 'checkbox', 'rules' => 'boolean'],
            ],
            'searchable' => ['title', 'authors', 'type'], 'slug_from' => 'title', 'status' => 'is_published',
        ],
        'pengguna' => [
            'title' => 'Pengguna', 'model' => User::class, 'search' => ['name', 'email', 'role'], 'admin_only' => true,
            'fields' => [
                'name' => ['label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:255'],
                'email' => ['label' => 'Email', 'type' => 'email', 'rules' => 'required|email|max:255|unique:users,email'],
                'role' => ['label' => 'Peran', 'type' => 'select', 'options' => ['admin' => 'Admin', 'editor' => 'Editor'], 'rules' => 'required|in:admin,editor'],
                'password' => ['label' => 'Kata sandi', 'type' => 'password', 'rules' => 'required|string|min:8'],
            ], 'searchable' => ['name', 'email', 'role'],
        ],
    ],
];

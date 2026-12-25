<?php

namespace Database\Seeders;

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
use Illuminate\Database\Seeder;
use RuntimeException;

class SamplePortalDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedUsers();

        $programs = [];
        foreach ([
            ['teknik-informatika', 'Teknik Informatika', 'Sarjana (S1)', 'Unggul'],
            ['teknik-elektro', 'Teknik Elektro', 'Sarjana (S1)', 'Unggul'],
            ['teknik-geomatika', 'Teknik Geomatika', 'Sarjana (S1)', 'Baik Sekali'],
            ['teknologi-pangan', 'Teknologi Pangan', 'Sarjana (S1)', 'Baik Sekali'],
        ] as [$slug, $name, $degree, $accreditation]) {
            $programs[$slug] = StudyProgram::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'degree' => $degree, 'accreditation' => $accreditation, 'description' => "Program studi {$name} mengembangkan pendidikan, riset, dan inovasi."],
            );
        }

        $researchers = [];
        foreach ([
            ['nadia-kusuma', 'Dr. Nadia Kusuma, S.Kom., M.T.', 'teknik-informatika', '0014088502', 'Lektor Kepala', 'nadia.kusuma@itk.ac.id', ['Edge Artificial Intelligence', 'Jaringan Sensor Nirkabel', 'Visi Komputer']],
            ['ahmad-fauzi', 'Ahmad Fauzi, S.Kom., M.Cs.', 'teknik-informatika', '0023069001', 'Lektor', 'ahmad.fauzi@itk.ac.id', ['Keamanan Siber', 'Pembelajaran Mesin']],
            ['arif-budiman', 'Dr. Eng. Arif Budiman, S.T., M.Eng.', 'teknik-elektro', '0017098203', 'Lektor Kepala', 'arif.budiman@itk.ac.id', ['Mikrogrid', 'Kendali Adaptif', 'Energi Terbarukan']],
            ['siti-rahmawati', 'Siti Rahmawati, S.T., M.Eng.', 'teknik-elektro', '0018029102', 'Lektor', 'siti.rahmawati@itk.ac.id', ['Elektronika Daya', 'Sistem Tenaga']],
            ['bagus-prakoso', 'Ir. Bagus Prakoso, Ph.D.', 'teknik-geomatika', '0021058701', 'Lektor', 'bagus.prakoso@itk.ac.id', ['Penginderaan Jauh', 'Sistem Informasi Geografis', 'Ekosistem Gambut']],
            ['ratna-sari-dewi', 'Dr. Ratna Sari Dewi, M.Si.', 'teknologi-pangan', '0012108804', 'Lektor', 'ratna.dewi@itk.ac.id', ['Pangan Tropis', 'Senyawa Bioaktif', 'Bioproses']],
        ] as [$slug, $name, $programSlug, $nidn, $position, $email, $interests]) {
            $researchers[$slug] = Researcher::updateOrCreate(
                ['slug' => $slug],
                [
                    'study_program_id' => $programs[$programSlug]->id,
                    'name' => $name,
                    'nidn' => $nidn,
                    'position' => $position,
                    'email' => $email,
                    'bio' => 'Dosen dan peneliti Institut Teknologi Khatulistiwa dengan fokus pada '.implode(', ', $interests).'.',
                    'research_interests' => $interests,
                ],
            );
        }

        $this->seedPublications($researchers);
        $this->seedOtherContent();
    }

    private function seedUsers(): void
    {
        $accounts = [
            ['admin', config('portal.admin_email'), config('portal.admin_password'), 'Administrator'],
            ['editor', config('portal.editor_email'), config('portal.editor_password'), 'Editor Portal'],
        ];

        foreach ($accounts as [$role, $email, $password, $name]) {
            if (! filled($email) && ! filled($password)) {
                continue;
            }

            if (! filled($email) || ! filled($password)) {
                $prefix = strtoupper($role);
                throw new RuntimeException("Isi {$prefix}_EMAIL dan {$prefix}_PASSWORD berpasangan di .env.");
            }

            User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => $password, 'role' => $role, 'email_verified_at' => now()],
            );
        }
    }

    /** @param array<string, Researcher> $researchers */
    private function seedPublications(array $researchers): void
    {
        $items = [
            ['optimasi-jaringan-sensor-edge-ai', 'Optimasi Jaringan Sensor Nirkabel Berbasis Edge AI untuk Pemantauan Kualitas Udara', 'nadia-kusuma', 2026, 'jurnal', 'IEEE Internet of Things Journal'],
            ['model-visi-komputer-lingkungan', 'Model Visi Komputer Ringan untuk Pemantauan Lingkungan Berkelanjutan', 'nadia-kusuma', 2025, 'prosiding', 'International Conference on Smart Systems'],
            ['deteksi-anomali-perangkat-iot', 'Deteksi Anomali pada Perangkat IoT Menggunakan Pembelajaran Mesin', 'nadia-kusuma', 2024, 'jurnal', 'Jurnal Teknologi Informasi'],
            ['arsitektur-komputasi-tepi', 'Arsitektur Komputasi Tepi untuk Kota Cerdas Tropis', 'nadia-kusuma', 2023, 'buku', 'Penerbit Teknologi Nusantara'],
            ['analisis-keamanan-jaringan-kampus', 'Analisis Keamanan Jaringan Kampus Berbasis Risiko', 'nadia-kusuma', 2021, 'lainnya', 'Laporan Riset ITK'],
            ['pembelajaran-mesin-data-spasial', 'Pembelajaran Mesin untuk Klasifikasi Data Spasial Skala Besar', 'ahmad-fauzi', 2026, 'prosiding', 'Seminar Nasional Informatika'],
            ['perlindungan-data-akademik', 'Perlindungan Data Akademik pada Sistem Terdistribusi', 'ahmad-fauzi', 2025, 'jurnal', 'Jurnal Sistem Informasi'],
            ['evaluasi-model-bahasa-indonesia', 'Evaluasi Model Bahasa Indonesia untuk Layanan Informasi Publik', 'ahmad-fauzi', 2024, 'lainnya', 'Prosiding Riset Digital'],
            ['komputasi-awan-terapan', 'Komputasi Awan Terapan untuk Layanan Pendidikan Tinggi', 'ahmad-fauzi', 2022, 'buku', 'Penerbit Khatulistiwa'],
            ['kendali-adaptif-inverter-mikrogrid', 'Kendali Adaptif Inverter Mikrogrid Surya pada Beban Fluktuatif', 'arif-budiman', 2026, 'jurnal', 'Jurnal Nasional Teknik Elektro'],
            ['stabilitas-mikrogrid-pesisir', 'Stabilitas Mikrogrid Hibrida di Kawasan Pesisir', 'arif-budiman', 2025, 'prosiding', 'IEEE Power and Energy Conference'],
            ['strategi-pengisian-baterai-surya', 'Strategi Pengisian Baterai pada Pembangkit Surya Terdistribusi', 'arif-budiman', 2023, 'jurnal', 'Jurnal Energi Terbarukan'],
            ['integrasi-energi-terbarukan', 'Integrasi Energi Terbarukan untuk Sistem Tenaga Lokal', 'siti-rahmawati', 2026, 'prosiding', 'Konferensi Teknik Elektro Indonesia'],
            ['diagnostik-konverter-daya', 'Diagnostik Gangguan Konverter Daya Berbasis Sinyal Arus', 'siti-rahmawati', 2024, 'jurnal', 'Jurnal Rekayasa Elektrika'],
            ['manajemen-beban-cerdas', 'Manajemen Beban Cerdas pada Jaringan Distribusi', 'siti-rahmawati', 2021, 'buku', 'Penerbit Ilmu Terapan'],
            ['pemodelan-geospasial-lahan-gambut', 'Pemodelan Geospasial Dinamika Lahan Gambut Berbasis Citra Radar', 'bagus-prakoso', 2026, 'prosiding', 'IEEE Geoscience and Remote Sensing Symposium'],
            ['pemetaan-perubahan-garis-pantai', 'Pemetaan Perubahan Garis Pantai dengan Penginderaan Jauh', 'bagus-prakoso', 2025, 'jurnal', 'Jurnal Geospasial Indonesia'],
            ['pemantauan-vegetasi-tropis', 'Pemantauan Vegetasi Tropis Menggunakan Citra Satelit Multispektral', 'bagus-prakoso', 2022, 'lainnya', 'Laporan Penelitian Geomatika'],
            ['karakterisasi-senyawa-bioaktif', 'Karakterisasi Senyawa Bioaktif Buah Lokal Kalimantan', 'ratna-sari-dewi', 2025, 'jurnal', 'Journal of Tropical Food Science'],
            ['inovasi-pangan-fermentasi', 'Inovasi Pangan Fermentasi Berbasis Bahan Lokal', 'ratna-sari-dewi', 2023, 'buku', 'Penerbit Pangan Nusantara'],
        ];

        foreach ($items as [$slug, $title, $researcherSlug, $year, $type, $venue]) {
            Publication::updateOrCreate(
                ['slug' => $slug],
                [
                    'researcher_id' => $researchers[$researcherSlug]->id,
                    'title' => $title,
                    'authors' => $researchers[$researcherSlug]->name,
                    'type' => $type,
                    'abstract' => "Publikasi ini membahas {$title} melalui pendekatan riset terapan dan analisis data.",
                    'published_year' => $year,
                    'venue' => $venue,
                    'doi_url' => 'https://doi.org/10.1234/itk.'.str_replace('-', '.', $slug),
                    'is_published' => true,
                ],
            );
        }
    }

    private function seedOtherContent(): void
    {
        foreach ([
            ['slug' => 'visi-misi', 'title' => 'Visi dan Misi', 'content' => 'Menjadi institut teknologi unggul yang mendorong pembangunan berkelanjutan melalui pendidikan dan riset.'],
            ['slug' => 'sambutan-rektor', 'title' => 'Sambutan Pimpinan', 'content' => 'Selamat datang di portal resmi Institut Teknologi Khatulistiwa.'],
        ] as $page) {
            Page::updateOrCreate(['slug' => $page['slug']], $page + ['is_published' => true]);
        }

        foreach ([
            ['slug' => 'peresmian-laboratorium-mikrogrid', 'title' => 'Laboratorium Mikrogrid Surya Terpadu Resmi Dibuka', 'category' => 'Kampus Hijau'],
            ['slug' => 'hibah-riset-internal', 'title' => 'Pembukaan Proposal Hibah Riset Internal Dosen', 'category' => 'Pengumuman'],
            ['slug' => 'inovasi-mahasiswa-itk', 'title' => 'Inovasi Mahasiswa ITK Raih Penghargaan Nasional', 'category' => 'Prestasi'],
        ] as $index => $post) {
            Post::updateOrCreate(
                ['slug' => $post['slug']],
                [
                    'title' => $post['title'],
                    'type' => $post['category'] === 'Pengumuman' ? 'announcement' : 'news',
                    'category' => $post['category'],
                    'excerpt' => "Informasi terbaru dari Institut Teknologi Khatulistiwa: {$post['title']}.",
                    'body' => "Institut Teknologi Khatulistiwa menyampaikan informasi berikut. {$post['title']}.",
                    'is_published' => true,
                    'published_at' => now()->subDays($index),
                ],
            );
        }

        foreach ([
            ['pustaka-komputasi', 'Pusat Komputasi Berkinerja Tinggi', 'Komputasi dan Kecerdasan Buatan'],
            ['laboratorium-mikrogrid', 'Laboratorium Mikrogrid Surya', 'Energi Terbarukan'],
            ['laboratorium-pangan', 'Laboratorium Teknologi Pangan', 'Pangan dan Bioproses'],
        ] as $index => [$slug, $name, $category]) {
            Facility::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'category' => $category, 'description' => "Fasilitas pembelajaran dan riset untuk bidang {$category}.", 'sort_order' => $index, 'is_published' => true],
            );
        }

        foreach ([
            ['Inovasi untuk Masa Depan', 'Pendidikan, riset, dan kolaborasi untuk kemajuan bangsa.'],
            ['Riset dari Khatulistiwa', 'Mengembangkan solusi teknologi yang berdampak bagi masyarakat.'],
        ] as $index => [$title, $subtitle]) {
            HeroSlide::firstOrCreate(
                ['title' => $title],
                ['subtitle' => $subtitle, 'image' => 'images/hero-placeholder.jpg', 'sort_order' => $index, 'is_active' => true],
            );
        }

        foreach ([
            ['Alumni ITK', 'Alumni', 'Pendidikan yang relevan dan lingkungan inovatif membekali kami untuk berkarya.'],
            ['Mitra Riset', 'Mitra', 'Kolaborasi dengan ITK membuka ruang bagi riset terapan yang berdampak.'],
        ] as $index => [$name, $role, $quote]) {
            Testimonial::firstOrCreate(
                ['name' => $name],
                ['role' => $role, 'quote' => $quote, 'sort_order' => $index, 'is_published' => true],
            );
        }

        foreach ([
            ['Sistem Informasi Akademik', 'https://akademik.example.test', 'Layanan'],
            ['Perpustakaan Digital', 'https://perpustakaan.example.test', 'Layanan'],
            ['Penerimaan Mahasiswa', 'https://pmb.example.test', 'Akademik'],
        ] as $index => [$label, $url, $group]) {
            SiteLink::firstOrCreate(
                ['label' => $label],
                ['url' => $url, 'group_name' => $group, 'sort_order' => $index, 'is_active' => true],
            );
        }
    }
}

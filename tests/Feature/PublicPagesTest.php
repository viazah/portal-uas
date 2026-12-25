<?php

namespace Tests\Feature;

use Database\Seeders\SamplePortalDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SamplePortalDataSeeder::class);
    }

    public function test_public_pages_render_from_database(): void
    {
        foreach ([
            '/', '/profil', '/program-studi', '/fasilitas', '/berita',
            '/publikasi', '/peneliti',
        ] as $path) {
            $this->get($path)->assertOk();
        }

        $this->get('/')->assertSee('Riset dari Khatulistiwa');
        $this->get('/profil')->assertSee('Menjadi institut teknologi unggul');
    }

    public function test_public_detail_pages_show_published_database_records_and_unknown_slugs_404(): void
    {
        $this->get('/berita/inovasi-mahasiswa-itk')
            ->assertOk()
            ->assertSee('Inovasi Mahasiswa ITK Raih Penghargaan Nasional');

        $this->get('/publikasi/optimasi-jaringan-sensor-edge-ai')
            ->assertOk()
            ->assertSee('Abstrak');

        $this->get('/peneliti/nadia-kusuma')
            ->assertOk()
            ->assertSee('Publikasi peneliti');

        $this->get('/berita/tidak-ada')->assertNotFound();
        $this->get('/publikasi/tidak-ada')->assertNotFound();
        $this->get('/peneliti/tidak-ada')->assertNotFound();
    }
}

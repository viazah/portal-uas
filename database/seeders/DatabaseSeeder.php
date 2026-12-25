<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed data contoh portal dan akun dari konfigurasi environment.
     */
    public function run(): void
    {
        $this->call(SamplePortalDataSeeder::class);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Urutan eksekusi PENTING:
     * 1. RoleSeeder  — harus ada sebelum UserSeeder
     * 2. UserSeeder  — assign role ke user default
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            JenisPerizinanSeeder::class,
            InformasiLayananSeeder::class,
        ]);
    }
}

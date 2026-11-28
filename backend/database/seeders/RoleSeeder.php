<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Pemohon',
                'slug' => 'pemohon',
                'description' => 'Masyarakat yang mengajukan permohonan layanan.',
            ],
            [
                'name' => 'Operator',
                'slug' => 'operator',
                'description' => 'Bagian Umum yang menangani administrasi dan disposisi permohonan.',
            ],
            [
                'name' => 'Petugas',
                'slug' => 'petugas',
                'description' => 'Bagian Tata Ruang yang menangani pemeriksaan teknis, survey, analisis, dan penerbitan permohonan.',
            ],
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Staf IT Dinas yang mengelola sistem, user, master data, monitoring, dan laporan.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                $role
            );
        }
    }
}
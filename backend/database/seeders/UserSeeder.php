<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed user default untuk setiap role.
     *
     * PENTING:
     * - User ini hanya untuk keperluan development & testing.
     * - Jangan gunakan di production tanpa mengganti password.
     * - Menggunakan updateOrCreate agar aman dijalankan berulang kali.
     */
    public function run(): void
    {
        $users = [
            [
                'name'     => 'Admin Sistem',
                'alamat'   => 'Jl. Pembangunan No.1',
                'phone'    => '081100000001',
                'email'    => 'admin@pupr.test',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ],
            [
                'name'     => 'Operator Umum',
                'alamat'   => 'Jl. Pembangunan No.2',
                'phone'    => '081100000002',
                'email'    => 'operator@pupr.test',
                'password' => Hash::make('password'),
                'role'     => 'operator',
            ],
            [
                'name'     => 'Petugas Tata Ruang',
                'alamat'   => 'Jl. Pembangunan No.3',
                'phone'    => '081100000003',
                'email'    => 'petugas@pupr.test',
                'password' => Hash::make('password'),
                'role'     => 'petugas',
            ],
            [
                'name'     => 'Pemohon Contoh',
                'alamat'   => 'Jl. Pembangunan No.5',
                'phone'    => '081100000005',
                'email'    => 'pemohon@pupr.test',
                'password' => Hash::make('password'),
                'role'     => 'pemohon',
            ],
        ];

        foreach ($users as $data) {
            // Ambil slug role sebelum dipisah dari data user
            $roleSlug = $data['role'];
            unset($data['role']);

            // Buat atau update user berdasarkan email
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                $data
            );

            // Ambil role dari database
            $role = Role::where('slug', $roleSlug)->first();

            if ($role) {
                $user->roles()->sync([$role->id]);
            }
        }
    }
}

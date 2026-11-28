<?php

namespace Database\Seeders;

use App\Models\ProfilDinas;
use Illuminate\Database\Seeder;

class ProfilDinasSeeder extends Seeder
{
    public function run(): void
    {
        ProfilDinas::updateOrCreate(
            ['id' => 1],
            [
                'nama_dinas' => 'Dinas PUPR Kabupaten Garut',
                'sub_nama'   => 'Dinas Pekerjaan Umum dan Penataan Ruang',
                'visi'       => 'Terwujudnya Infrastruktur Pekerjaan Umum dan Penataan Ruang yang Berkualitas dalam Mendukung Kabupaten Garut Bermartabat, Nyaman dan Sejahtera',
                'misi'       => [
                    'Meningkatkan kualitas aparatur sipil negara yang profesional dan beretika.',
                    'Meningkatkan tata kelola organisasi dalam perencanaan, pelaksanaan dan pengawasan yang terpadu dan tepat sasaran.',
                    'Mewujudkan infrastruktur jalan, permukiman, sumber daya air, bangunan, yang berkualitas dan memadai dengan berbasis penataan ruang.',
                    'Meningkatkan kualitas dan kuantitas sarana penunjang sumber daya manusia dan infrastruktur.',
                ],
                'alamat'     => 'Jl. Raya Samarang No.117, Sukagalih, Kec. Tarogong Kidul, Kabupaten Garut, Jawa Barat 44151',
                'telepon'    => '(0262) 233730',
                'email'      => 'pupr@garutkab.go.id',
                'foto'       => null,
            ]
        );
    }
}

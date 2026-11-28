<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\User;
use Illuminate\Database\Seeder;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $penulis = User::whereHas('roles', fn($q) => $q->where('slug', 'operator'))->first()
            ?? User::first();

        if (!$penulis) return;

        $beritaSample = [
            [
                'judul'     => 'Sosialisasi Sistem Perizinan Online Tata Ruang e-Lisence PUPR Garut',
                'ringkasan' => 'Dinas PUPR Garut meluncurkan perizinan online KRK dan Siteplan terintegrasi.',
                'konten'    => 'Dinas Pekerjaan Umum dan Penataan Ruang (PUPR) Kabupaten Garut kini menyediakan layanan digital mandiri perizinan Keterangan Rencana Kota (KRK) dan Pengesahan Site Plan untuk mempermudah masyarakat dan investor.',
                'kategori'  => 'informasi_terkini',
            ],
            [
                'judul'     => 'Panduan Pelayanan Informasi Penataan Ruang Kabupaten Garut',
                'ringkasan' => 'Simak persyaratan dan alur pengajuan perizinan KRK & Siteplan terbaru.',
                'konten'    => 'Masyarakat yang akan mendirikan bangunan atau investasi di wilayah Garut wajib memperhatikan kesesuaian tata ruang dan pengesahan Site Plan sesuai Perda Kabupaten Garut.',
                'kategori'  => 'berita',
            ],
            [
                'judul'     => 'Inovasi Pelayanan Publik Dinas PUPR Kabupaten Garut',
                'ringkasan' => 'Komitmen PUPR Garut mewujudkan pelayanan perizinan transparan dan cepat.',
                'konten'    => 'Dengan motto Garut Bermartabat, Nyaman dan Sejahtera, Dinas PUPR terus meningkatkan sarana dan kualitas SDM untuk pelayanan publik yang prima.',
                'kategori'  => 'berita',
            ],
        ];

        foreach ($beritaSample as $b) {
            Berita::updateOrCreate(
                ['judul' => $b['judul']],
                array_merge($b, ['penulis_id' => $penulis->id])
            );
        }
    }
}

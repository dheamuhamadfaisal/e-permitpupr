<?php

namespace Database\Seeders;

use App\Models\JenisPerizinan;
use Illuminate\Database\Seeder;

class JenisPerizinanSeeder extends Seeder
{
    /**
     * Seed master data jenis perizinan resmi PUPR Garut.
     *
     * HANYA 3 LAYANAN PERIZINAN UTAMA (Sisanya dipindah ke InformasiLayananSeeder):
     * 1. KRK      - Keterangan Rencana Kota
     * 2. SITEPLAN - Pengesahan Site Plan
     * 3. RUMIJA   - Izin Pemanfaatan Ruang Milik Jalan
     */
    public function run(): void
    {
        $jenisPerizinan = [
            [
                'kode'           => 'KRK',
                'nama'           => 'Keterangan Rencana Kota',
                'deskripsi'      => 'Keterangan Rencana Kabupaten/Kota untuk rencana pemanfaatan ruang',
                'tentang'        => 'Keterangan Rencana Kota (KRK) adalah dokumen informasi kesesuaian rencana tata ruang yang memuat garis sempadan, peruntukan lahan, dan koefisien tata bangunan di wilayah Kabupaten Garut.',
                'alur'           => [
                    '1. Pemohon mengajukan permohonan KRK secara online',
                    '2. Validasi kelengkapan berkas oleh Bidang Tata Ruang',
                    '3. Kunjungan lapangan & survey lokasi (kondisional)',
                    '4. Analisis kesesuaian tata ruang oleh Bidang Tata Ruang',
                    '5. Penerbitan Surat Keterangan Rencana Kota (KRK)'
                ],
                'persyaratan'    => [
                    'Foto KTP Pemohon (PDF/Gambar Jelas)',
                    'Dokumen Sertifikat Tanah (PDF)',
                    'Polygon Batas Lahan (SHP/KML/KMZ)',
                ],
                'estimasi_waktu' => 14,
                'status'         => 'aktif',
            ],
            [
                'kode'           => 'SITEPLAN',
                'nama'           => 'Site Plan',
                'deskripsi'      => 'Pengesahan Tata Letak dan Perencanaan Lahan',
                'tentang'        => 'Pengesahan Site Plan adalah persetujuan atas gambaran rancangan penataan tata letak bangunan dan fasilitas penunjang di atas lahan perencanaan di Kabupaten Garut.',
                'alur'           => [
                    '1. Pemohon mengajukan permohonan Pengesahan Siteplan online',
                    '2. Validasi kelengkapan berkas oleh Bidang Tata Ruang',
                    '3. Kunjungan lapangan & survey lokasi (WAJIB)',
                    '4. Analisis kesesuaian tata ruang oleh Bidang Tata Ruang',
                    '5. Penerbitan Surat Pengesahan Site Plan'
                ],
                'persyaratan'    => [
                    'NIB (Nomor Induk Berusaha)',
                    'Dokumen KKPR & Surat KRK (Terbit)',
                    'Dokumen kepemilikan lahan (SHM/AJB/SPH)',
                    'Dokumen Lingkungan (Amdal/UKL UPL/SPPL)',
                    'Rekomendasi Peil Banjir & Andalalin',
                    'Rencana Gambar Site Plan format DWG'
                ],
                'estimasi_waktu' => 14,
                'status'         => 'aktif',
            ],
            [
                'kode'           => 'RUMIJA',
                'nama'           => 'Rumija',
                'deskripsi'      => 'Izin Pemanfaatan Ruang Milik Jalan untuk berbagai keperluan',
                'tentang'        => 'Izin Pemanfaatan Ruang Milik Jalan (Rumija) adalah izin yang diberikan untuk memanfaatkan bagian-bagian jalan seperti ruang manfaat jalan, ruang milik jalan, dan ruang pengawasan jalan untuk keperluan tertentu tanpa mengganggu fungsi utama jalan.',
                'alur'           => [
                    '1. Pemohon mengajukan permohonan izin Rumija',
                    '2. Verifikasi persyaratan administrasi',
                    '3. Survey lokasi jalan dan dampak lalu lintas',
                    '4. Pembayaran retribusi (jika ada)',
                    '5. Penerbitan izin Rumija'
                ],
                'persyaratan'    => [
                    'Surat permohonan resmi',
                    'Identitas pemohon (KTP/NPWP)',
                    'Gambar denah lokasi kegiatan',
                    'Rencana teknis pemanfaatan',
                    'Surat pernyataan sanggup memperbaiki kerusakan'
                ],
                'estimasi_waktu' => 14,
                'status'         => 'aktif',
            ],
        ];

        foreach ($jenisPerizinan as $item) {
            JenisPerizinan::updateOrCreate(
                ['kode' => $item['kode']],
                $item
            );
        }

        // Bersihkan data lama di luar scope
        JenisPerizinan::whereNotIn('kode', ['KRK', 'SITEPLAN', 'RUMIJA'])->delete();
    }
}

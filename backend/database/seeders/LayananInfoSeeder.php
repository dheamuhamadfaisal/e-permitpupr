<?php

namespace Database\Seeders;

use App\Models\JenisPerizinan;
use Illuminate\Database\Seeder;

/**
 * Seeder untuk mengisi field 'tentang' dan 'alur' pada jenis perizinan yang sudah ada.
 * Field ini sebelumnya di-hardcode di Flutter, sekarang disimpan di database.
 */
class LayananInfoSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'KRK' => [
                'tentang' => 'Keterangan Rencana Kota (KRK) adalah dokumen informasi kesesuaian rencana tata ruang yang memuat garis sempadan, peruntukan lahan, dan koefisien tata bangunan di wilayah Kabupaten Garut.',
                'alur' => [
                    '1. Pemohon mengajukan permohonan KRK secara online',
                    '2. Validasi kelengkapan berkas oleh Bidang Tata Ruang',
                    '3. Kunjungan lapangan & survey lokasi (kondisional)',
                    '4. Analisis kesesuaian tata ruang oleh Bidang Tata Ruang',
                    '5. Penerbitan Surat Keterangan Rencana Kota (KRK)',
                ],
            ],
            'SITEPLAN' => [
                'tentang' => 'Pengesahan Site Plan adalah persetujuan atas gambaran rancangan penataan tata letak bangunan dan fasilitas penunjang di atas lahan perencanaan di Kabupaten Garut.',
                'alur' => [
                    '1. Pemohon mengajukan permohonan Pengesahan Siteplan online',
                    '2. Validasi kelengkapan berkas oleh Bidang Tata Ruang',
                    '3. Kunjungan lapangan & survey lokasi (WAJIB)',
                    '4. Analisis kesesuaian tata ruang oleh Bidang Tata Ruang',
                    '5. Penerbitan Surat Pengesahan Site Plan',
                ],
            ],
            'PKKPR' => [
                'tentang' => 'Persetujuan Kesesuaian Kegiatan Pemanfaatan Ruang (PKKPR) adalah persetujuan yang diberikan oleh pemerintah daerah kepada pelaku usaha atau masyarakat yang akan melakukan kegiatan pemanfaatan ruang. PKKPR memastikan bahwa kegiatan yang akan dilakukan sesuai dengan rencana tata ruang yang berlaku.',
                'alur' => [
                    '1. Pemohon mengajukan permohonan PKKPR',
                    '2. Verifikasi berkas dan dokumen oleh Bidang Tata Ruang',
                    '3. Koordinasi dengan instansi terkait & kunjungan lapangan',
                    '4. Rapat tim teknis & analisis tata ruang',
                    '5. Penerbitan PKKPR',
                ],
            ],
            'PEIL' => [
                'tentang' => 'Peil Banjir adalah rekomendasi ketinggian elevasi bangunan yang diterbitkan untuk memastikan bangunan yang akan dibangun berada pada ketinggian yang aman dari risiko banjir. Layanan ini penting untuk perencanaan pembangunan di daerah rawan banjir.',
                'alur' => [
                    '1. Pemohon mengajukan permohonan Peil Banjir',
                    '2. Verifikasi berkas dan penentuan lokasi survey',
                    '3. Survey elevasi tanah dan sistem drainase',
                    '4. Analisis hidrologi dan penentuan peil banjir',
                    '5. Penerbitan rekomendasi Peil Banjir',
                ],
            ],
            'RUMIJA' => [
                'tentang' => 'Izin Pemanfaatan Ruang Milik Jalan (Rumija) adalah izin yang diberikan untuk memanfaatkan bagian-bagian jalan seperti ruang manfaat jalan, ruang milik jalan, dan ruang pengawasan jalan untuk keperluan tertentu tanpa mengganggu fungsi utama jalan.',
                'alur' => [
                    '1. Pemohon mengajukan permohonan izin Rumija',
                    '2. Verifikasi persyaratan administrasi',
                    '3. Survey lokasi jalan dan dampak lalu lintas',
                    '4. Pembayaran retribusi (jika ada)',
                    '5. Penerbitan izin Rumija',
                ],
            ],
            'PBG' => [
                'tentang' => 'Persetujuan Bangunan Gedung (PBG) adalah perizinan yang diberikan kepada pemilik bangunan gedung untuk membangun baru, mengubah, memperluas, mengurangi, dan/atau memelihara bangunan gedung sesuai dengan standar teknis bangunan gedung yang berlaku.',
                'alur' => [
                    '1. Pemohon mengajukan dokumen rencana teknis',
                    '2. Konsultasi perencanaan bangunan gedung',
                    '3. Pemeriksaan pemenuhan standar teknis',
                    '4. Penerbitan Sertifikat Laik Fungsi (SLF) awal',
                    '5. Penerbitan PBG',
                ],
            ],
            'SLF' => [
                'tentang' => 'Sertifikat Laik Fungsi (SLF) adalah sertifikat yang diterbitkan oleh pemerintah daerah untuk menyatakan kelaikan fungsi suatu bangunan gedung sebelum dimanfaatkan. SLF memastikan bahwa bangunan aman, nyaman, andal, dan ramah lingkungan.',
                'alur' => [
                    '1. Pemohon mengajukan permohonan SLF',
                    '2. Pemeriksaan dokumen as-built drawing',
                    '3. Inspeksi lapangan oleh tim pengawas',
                    '4. Rapat pleno penilaian kelaikan fungsi',
                    '5. Penerbitan Sertifikat Laik Fungsi',
                ],
            ],
            'IRIGASI' => [
                'tentang' => 'Izin Pemanfaatan Air dan Jaringan Irigasi Teknis adalah perizinan yang mengatur penggunaan sumber daya air dan infrastruktur irigasi milik daerah agar tetap terjaga kelestariannya serta tidak mengganggu pasokan air untuk pertanian.',
                'alur' => [
                    '1. Pemohon mengajukan permohonan izin irigasi',
                    '2. Verifikasi berkas administrasi dan teknis',
                    '3. Survey lapangan bersama dinas terkait',
                    '4. Penilaian kelayakan teknis debit air',
                    '5. Penerbitan izin pemanfaatan',
                ],
            ],
        ];

        foreach ($data as $kode => $info) {
            JenisPerizinan::where('kode', $kode)->update([
                'tentang' => $info['tentang'],
                'alur'    => json_encode($info['alur']),
            ]);
        }
    }
}

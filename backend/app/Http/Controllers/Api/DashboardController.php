<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JenisPerizinan;
use App\Models\Permohonan;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * GET /api/dashboard/pemohon
     *
     * Dashboard statistik untuk Pemohon.
     */
    public function pemohon(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $baseQuery = Permohonan::where('user_id', $userId);

        $totalPermohonan = (clone $baseQuery)->count();
        $totalDraft      = (clone $baseQuery)->where('status', Permohonan::STATUS_DRAFT)->count();
        $totalProses     = (clone $baseQuery)->whereIn('status', [
            Permohonan::STATUS_DIAJUKAN,
            Permohonan::STATUS_DALAM_VALIDASI_KELENGKAPAN,
            Permohonan::STATUS_PERLU_KUNJUNGAN_LAPANGAN,
            Permohonan::STATUS_DALAM_ANALISIS,
            Permohonan::STATUS_SIAP_TERBIT,
            // Legacy mapping
            Permohonan::STATUS_PEMERIKSAAN_ADMINISTRASI,
            Permohonan::STATUS_LENGKAP,
            Permohonan::STATUS_DIDISPOSISIKAN,
            Permohonan::STATUS_PEMERIKSAAN_TEKNIS,
            Permohonan::STATUS_SURVEY,
            Permohonan::STATUS_REKOMENDASI,
            Permohonan::STATUS_MENUNGGU_VERIFIKASI,
        ])->count();
        $totalRevisi     = (clone $baseQuery)->whereIn('status', [Permohonan::STATUS_TIDAK_LENGKAP, Permohonan::STATUS_REVISI])->count();
        $totalDisetujui  = (clone $baseQuery)->whereIn('status', [Permohonan::STATUS_DISETUJUI, Permohonan::STATUS_SELESAI])->count();
        $totalDitolak    = (clone $baseQuery)->where('status', Permohonan::STATUS_DITOLAK)->count();

        $terbaru = (clone $baseQuery)->with('jenisPerizinan')->latest()->take(5)->get();

        return response()->json([
            'success' => true,
            'message' => 'Dashboard pemohon berhasil diambil.',
            'data'    => [
                'total_permohonan' => $totalPermohonan,
                'draft'            => $totalDraft,
                'sedang_diproses'  => $totalProses,
                'perlu_revisi'     => $totalRevisi,
                'disetujui'        => $totalDisetujui,
                'ditolak'          => $totalDitolak,
                'permohonan_terbaru' => $terbaru,
            ],
        ]);
    }

    /**
     * GET /api/dashboard/operator
     *
     * Dashboard statistik untuk Operator Bagian Umum.
     */
    public function operator(): JsonResponse
    {
        $totalBerita = \App\Models\Berita::where('kategori', 'berita')->count();
        $totalLayanan = \App\Models\InformasiLayanan::count();
        $bannerAktif = \App\Models\Berita::where('kategori', 'informasi_terkini')->count();
        $profilDinas = \App\Models\ProfilDinas::count();

        return response()->json([
            'success' => true,
            'message' => 'Dashboard operator berhasil diambil.',
            'data'    => [
                'total_berita'   => $totalBerita,
                'info_layanan'   => $totalLayanan,
                'banner_aktif'   => $bannerAktif,
                'profil_dinas'   => $profilDinas,
            ],
        ]);
    }

    /**
     * GET /api/dashboard/petugas
     *
     * Dashboard statistik untuk Petugas Tata Ruang (Validator Utama).
     */
    public function petugas(): JsonResponse
    {
        $totalPermohonan  = Permohonan::where('status', '!=', Permohonan::STATUS_DRAFT)->count();
        $diajukan         = Permohonan::whereIn('status', [Permohonan::STATUS_DIAJUKAN, Permohonan::STATUS_DALAM_VALIDASI_KELENGKAPAN, Permohonan::STATUS_PEMERIKSAAN_ADMINISTRASI])->count();
        $kunjunganLapangan= Permohonan::whereIn('status', [Permohonan::STATUS_PERLU_KUNJUNGAN_LAPANGAN, Permohonan::STATUS_SURVEY])->count();
        $dalamAnalisis    = Permohonan::whereIn('status', [Permohonan::STATUS_DALAM_ANALISIS, Permohonan::STATUS_REKOMENDASI, Permohonan::STATUS_PEMERIKSAAN_TEKNIS])->count();
        $siapTerbit       = Permohonan::where('status', Permohonan::STATUS_SIAP_TERBIT)->count();
        $terbit           = Permohonan::whereIn('status', [Permohonan::STATUS_TERBIT, Permohonan::STATUS_SELESAI, Permohonan::STATUS_DISETUJUI])->count();
        $perluRevisi      = Permohonan::whereIn('status', [Permohonan::STATUS_PERLU_REVISI, Permohonan::STATUS_TIDAK_LENGKAP])->count();
        $ditolakPermanen  = Permohonan::whereIn('status', [Permohonan::STATUS_DITOLAK_PERMANEN, Permohonan::STATUS_DITOLAK])->count();

        $krkCount      = Permohonan::whereHas('jenisPerizinan', fn($j) => $j->where('kode', 'KRK'))->where('status', '!=', Permohonan::STATUS_DRAFT)->count();
        $siteplanCount = Permohonan::whereHas('jenisPerizinan', fn($j) => $j->where('kode', 'SITEPLAN'))->where('status', '!=', Permohonan::STATUS_DRAFT)->count();

        $terbaru = Permohonan::with(['pemohon', 'jenisPerizinan'])
            ->where('status', '!=', Permohonan::STATUS_DRAFT)
            ->latest()
            ->take(10)
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Dashboard petugas berhasil diambil.',
            'data'    => [
                'total_permohonan'       => $totalPermohonan,
                'diajukan'               => $diajukan,
                'perlu_kunjungan_lapangan'=> $kunjunganLapangan,
                'dalam_analisis'          => $dalamAnalisis,
                'siap_terbit'            => $siapTerbit,
                'terbit'                 => $terbit,
                'perlu_revisi'           => $perluRevisi,
                'ditolak_permanen'       => $ditolakPermanen,
                'krk_count'              => $krkCount,
                'siteplan_count'         => $siteplanCount,
                'permohonan_terbaru'     => $terbaru,
            ],
        ]);
    }

    /**
     * GET /api/dashboard/admin
     *
     * Dashboard statistik komprehensif untuk Admin IT.
     */
    public function admin(): JsonResponse
    {
        $totalUser       = User::count();
        $totalPemohon    = User::whereHas('roles', fn($q) => $q->where('slug', 'pemohon'))->count();
        $totalOperator   = User::whereHas('roles', fn($q) => $q->where('slug', 'operator'))->count();
        $totalPetugas    = User::whereHas('roles', fn($q) => $q->where('slug', 'petugas'))->count();
        $totalVerifikator= User::whereHas('roles', fn($q) => $q->where('slug', 'verifikator'))->count();

        $totalPermohonan = Permohonan::count();

        // Statistik berdasarkan status
        $statistikStatus = Permohonan::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        // Statistik berdasarkan jenis perizinan
        $statistikJenis = JenisPerizinan::aktif()
            ->withCount('permohonan')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Dashboard admin berhasil diambil.',
            'data'    => [
                'total_user'        => $totalUser,
                'total_pemohon'     => $totalPemohon,
                'total_operator'    => $totalOperator,
                'total_petugas'     => $totalPetugas,
                'total_verifikator' => $totalVerifikator,
                'total_permohonan'  => $totalPermohonan,
                'statistik_status'  => $statistikStatus,
                'statistik_jenis'   => $statistikJenis,
            ],
        ]);
    }
}

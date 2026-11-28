<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Permohonan\StorePermohonanRequest;
use App\Http\Requests\Permohonan\UpdatePermohonanRequest;
use App\Models\Permohonan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PermohonanController extends Controller
{
    /**
     * GET /api/permohonan
     *
     * Daftar permohonan milik pemohon yang sedang login.
     * Filter opsional: ?status=draft&search=PM-2026
     * Pemohon HANYA dapat melihat permohonannya sendiri.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Permohonan::with(['jenisPerizinan'])
            ->where('user_id', $request->user()->id);

        if ($request->filled('status')) {
            if ($request->status === Permohonan::STATUS_DIAJUKAN) {
                // Saat user memfilter "diajukan" di icon bar, tampilkan semua yang sedang diproses
                $query->whereIn('status', [
                    Permohonan::STATUS_DIAJUKAN,
                    Permohonan::STATUS_DALAM_VALIDASI_KELENGKAPAN,
                    Permohonan::STATUS_PERLU_KUNJUNGAN_LAPANGAN,
                    Permohonan::STATUS_DALAM_ANALISIS,
                    Permohonan::STATUS_SIAP_TERBIT,
                    // Alias (Legacy)
                    Permohonan::STATUS_PEMERIKSAAN_ADMINISTRASI,
                    Permohonan::STATUS_LENGKAP,
                    Permohonan::STATUS_DIDISPOSISIKAN,
                    Permohonan::STATUS_PEMERIKSAAN_TEKNIS,
                    Permohonan::STATUS_SURVEY,
                    Permohonan::STATUS_REKOMENDASI,
                    Permohonan::STATUS_MENUNGGU_VERIFIKASI,
                ]);
            } else {
                $query->where('status', $request->status);
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_permohonan', 'like', "%{$search}%")
                  ->orWhereHas('jenisPerizinan', fn($j) => $j->where('nama', 'like', "%{$search}%")->orWhere('kode', 'like', "%{$search}%"));
            });
        }

        $data = $query->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Daftar permohonan berhasil diambil.',
            'data'    => $data,
        ]);
    }

    /**
     * GET /api/permohonan/{id}
     *
     * Detail permohonan beserta riwayat status.
     * Hanya boleh diakses oleh pemilik permohonan.
     */
    public function show(Request $request, Permohonan $permohonan): JsonResponse
    {
        // Ownership check — pemohon hanya boleh lihat miliknya sendiri
        if ($permohonan->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Permohonan tidak ditemukan.',
            ], 404);
        }

        $permohonan->load(['jenisPerizinan', 'histories.aktor']);

        return response()->json([
            'success' => true,
            'message' => 'Detail permohonan berhasil diambil.',
            'data'    => ['permohonan' => $permohonan],
        ]);
    }

    /**
     * GET /api/permohonan/my-krk-terbit
     *
     * Ambil daftar Surat KRK milik pemohon yang sudah TERBIT.
     * Digunakan sebagai prasyarat wajib untuk pengajuan Siteplan.
     */
    public function myKrkTerbit(Request $request): JsonResponse
    {
        $krkList = Permohonan::with(['jenisPerizinan'])
            ->where('user_id', $request->user()->id)
            ->whereHas('jenisPerizinan', fn($j) => $j->where('kode', 'KRK'))
            ->whereIn('status', [Permohonan::STATUS_TERBIT, Permohonan::STATUS_SELESAI, Permohonan::STATUS_DISETUJUI])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar KRK terbit berhasil diambil.',
            'data'    => ['krk_list' => $krkList],
        ]);
    }

    /**
     * POST /api/permohonan
     *
     * Membuat permohonan baru dengan status awal: draft / diajukan.
     */
    public function store(StorePermohonanRequest $request): JsonResponse
    {
        DB::beginTransaction();

        try {
            $jenis = \App\Models\JenisPerizinan::find($request->jenis_perizinan_id);

            // Jika pemohon memilih KRK terkait dari aplikasi
            $krkId = null;
            if ($request->filled('krk_terkait_id')) {
                $krk = Permohonan::where('id', $request->krk_terkait_id)
                    ->where('user_id', $request->user()->id)
                    ->first();
                if ($krk) {
                    $krkId = $krk->id;
                }
            }

            $nomor = Permohonan::generateNomor();

            $permohonan = Permohonan::create([
                'nomor_permohonan'   => $nomor,
                'user_id'            => $request->user()->id,
                'jenis_perizinan_id' => $request->jenis_perizinan_id,
                'krk_terkait_id'     => $krkId,
                'nama_perusahaan'    => $request->nama_perusahaan,
                'nama_direktur'      => $request->nama_direktur,
                'no_hp_penanggung_jawab' => $request->no_hp_penanggung_jawab,
                'rencana_kegiatan'   => $request->rencana_kegiatan,
                'alamat_lengkap'     => $request->alamat_lengkap,
                'luas_area'          => $request->luas_area,
                'tanggal_pengajuan'  => null,
                'status'             => Permohonan::STATUS_DRAFT,
                'percobaan_revisi'   => 0,
                'keterangan'         => $request->keterangan,
            ]);

            // Catat ke audit trail: permohonan pertama kali dibuat
            $permohonan->recordHistory(
                userId:     $request->user()->id,
                statusLama: null,
                statusBaru: Permohonan::STATUS_DRAFT,
                catatan:    'Permohonan dibuat oleh pemohon.'
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Permohonan berhasil dibuat.',
                'data'    => ['permohonan' => $permohonan->load(['jenisPerizinan', 'histories.aktor'])],
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Permohonan Store Error: ' . $e->getMessage(), ['exception' => $e]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server.',
                'errors'  => config('app.debug') ? ['exception' => $e->getMessage()] : (object)[],
            ], 500);
        }
    }

    /**
     * PUT /api/permohonan/{id}
     *
     * Update data permohonan oleh pemohon.
     * Hanya boleh diupdate saat status: draft atau tidak_lengkap.
     */
    public function update(UpdatePermohonanRequest $request, Permohonan $permohonan): JsonResponse
    {
        // Ownership check
        if ($permohonan->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Permohonan tidak ditemukan.',
            ], 404);
        }

        // Status check — hanya boleh edit saat draft atau tidak_lengkap
        if (!$permohonan->isEditableByPemohon()) {
            return response()->json([
                'success' => false,
                'message' => 'Permohonan tidak dapat diubah pada status saat ini.',
                'data'    => ['status' => $permohonan->status],
            ], 422);
        }

        DB::beginTransaction();

        try {
            if ($request->filled('jenis_perizinan_id')) {
                $permohonan->jenis_perizinan_id = $request->jenis_perizinan_id;
            }

            if ($request->has('keterangan')) {
                $permohonan->keterangan = $request->keterangan;
            }

            if ($request->has('rencana_kegiatan')) {
                $permohonan->rencana_kegiatan = $request->rencana_kegiatan;
            }

            if ($request->has('nama_perusahaan')) {
                $permohonan->nama_perusahaan = $request->nama_perusahaan;
            }

            if ($request->has('nama_direktur')) {
                $permohonan->nama_direktur = $request->nama_direktur;
            }

            if ($request->has('no_hp_penanggung_jawab')) {
                $permohonan->no_hp_penanggung_jawab = $request->no_hp_penanggung_jawab;
            }

            if ($request->has('alamat_lengkap')) {
                $permohonan->alamat_lengkap = $request->alamat_lengkap;
            }

            if ($request->has('luas_area')) {
                $permohonan->luas_area = $request->luas_area;
            }

            $permohonan->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Permohonan berhasil diperbarui.',
                'data'    => ['permohonan' => $permohonan->fresh(['jenisPerizinan'])],
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Permohonan Update Error: ' . $e->getMessage(), ['exception' => $e]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server.',
                'errors'  => config('app.debug') ? ['exception' => $e->getMessage()] : (object)[],
            ], 500);
        }
    }

    /**
     * POST /api/permohonan/{id}/ajukan
     *
     * Submit permohonan: mengubah status dari draft/tidak_lengkap → diajukan.
     * Tanggal pengajuan diset secara otomatis saat endpoint ini dipanggil.
     */
    public function ajukan(Request $request, Permohonan $permohonan): JsonResponse
    {
        // Ownership check
        if ($permohonan->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Permohonan tidak ditemukan.',
            ], 404);
        }

        // Hanya bisa submit jika status draft atau tidak_lengkap
        if (!$permohonan->isSubmittable()) {
            return response()->json([
                'success' => false,
                'message' => 'Permohonan tidak dapat diajukan pada status saat ini.',
                'data'    => ['status' => $permohonan->status],
            ], 422);
        }

        DB::beginTransaction();

        try {
            $statusLama = $permohonan->status;

            $permohonan->status             = Permohonan::STATUS_DIAJUKAN;
            $permohonan->tanggal_pengajuan  = now()->toDateString();
            $permohonan->save();

            // Catat ke audit trail
            $permohonan->recordHistory(
                userId:     $request->user()->id,
                statusLama: $statusLama,
                statusBaru: Permohonan::STATUS_DIAJUKAN,
                catatan:    $request->input('catatan', 'Permohonan diajukan oleh pemohon.')
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Permohonan berhasil diajukan.',
                'data'    => ['permohonan' => $permohonan->fresh(['jenisPerizinan', 'histories.aktor'])],
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Permohonan Ajukan Error: ' . $e->getMessage(), ['exception' => $e]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server.',
                'errors'  => config('app.debug') ? ['exception' => $e->getMessage()] : (object)[],
            ], 500);
        }
    }
}

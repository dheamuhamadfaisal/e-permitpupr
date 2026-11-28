<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Operator\PeriksaAdministrasiRequest;
use App\Models\JenisPerizinan;
use App\Models\Permohonan;
use App\Models\PermohonanDokumen;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OperatorController extends Controller
{
    /**
     * GET /api/operator/permohonan
     *
     * Melihat daftar permohonan yang perlu/sudah diproses oleh Operator.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Permohonan::with(['pemohon', 'jenisPerizinan', 'operator']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // Default filter: permohonan yang masuk ke operator
            $query->whereIn('status', [
                Permohonan::STATUS_DIAJUKAN,
                Permohonan::STATUS_PEMERIKSAAN_ADMINISTRASI,
                Permohonan::STATUS_TIDAK_LENGKAP,
                Permohonan::STATUS_LENGKAP,
                Permohonan::STATUS_DIDISPOSISIKAN,
            ]);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_permohonan', 'like', "%{$search}%")
                  ->orWhereHas('pemohon', fn($u) => $u->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('jenisPerizinan', fn($j) => $j->where('nama', 'like', "%{$search}%")->orWhere('kode', 'like', "%{$search}%"));
            });
        }

        $permohonan = $query->latest()->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Daftar permohonan untuk operator berhasil diambil.',
            'data'    => $permohonan,
        ]);
    }

    /**
     * GET /api/operator/permohonan/{id}
     *
     * Detail permohonan beserta pemohon, dokumen, dan history.
     */
    public function show(Permohonan $permohonan): JsonResponse
    {
        $permohonan->load([
            'pemohon',
            'jenisPerizinan',
            'operator',
            'petugas',
            'dokumen',
            'histories.aktor',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Detail permohonan berhasil diambil.',
            'data'    => ['permohonan' => $permohonan],
        ]);
    }

    /**
     * POST /api/operator/permohonan/{id}/periksa-administrasi
     *
     * Memeriksa administrasi awal & kelengkapan dokumen.
     */
    public function periksaAdministrasi(PeriksaAdministrasiRequest $request, Permohonan $permohonan): JsonResponse
    {
        DB::beginTransaction();

        try {
            $statusLama = $permohonan->status;
            $statusBaru = $request->status;

            $permohonan->status           = $statusBaru;
            $permohonan->catatan_operator = $request->catatan_operator ?? $permohonan->catatan_operator;
            $permohonan->operator_id      = $request->user()->id;
            $permohonan->save();

            // Update status verifikasi dokumen individual jika diberikan
            if ($request->filled('verifikasi_dokumen')) {
                foreach ($request->verifikasi_dokumen as $docItem) {
                    $dokumen = PermohonanDokumen::where('id', $docItem['id'])
                        ->where('permohonan_id', $permohonan->id)
                        ->first();

                    if ($dokumen) {
                        $dokumen->update([
                            'status_verifikasi' => $docItem['status_verifikasi'],
                            'catatan'           => $docItem['catatan'] ?? $dokumen->catatan,
                        ]);
                    }
                }
            }

            // Record audit trail
            $catatanHistory = "Pemeriksaan administrasi oleh Operator. Status: {$statusBaru}.";
            if ($request->filled('catatan_operator')) {
                $catatanHistory .= " Catatan: " . $request->catatan_operator;
            }

            $permohonan->recordHistory(
                userId:     $request->user()->id,
                statusLama: $statusLama,
                statusBaru: $statusBaru,
                catatan:    $catatanHistory
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pemeriksaan administrasi berhasil disimpan.',
                'data'    => ['permohonan' => $permohonan->fresh(['dokumen', 'operator', 'histories.aktor'])],
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan pemeriksaan administrasi.',
                'errors'  => ['exception' => $e->getMessage()],
            ], 500);
        }
    }

    /**
     * POST /api/operator/permohonan/{id}/teruskan
     *
     * Meneruskan permohonan yang sudah 'lengkap' ke Petugas (status: didisposisikan).
     */
    public function teruskan(Request $request, Permohonan $permohonan): JsonResponse
    {
        if ($permohonan->status !== Permohonan::STATUS_LENGKAP) {
            return response()->json([
                'success' => false,
                'message' => 'Permohonan hanya dapat diteruskan jika status administrasi sudah lengkap.',
                'data'    => ['status_saat_ini' => $permohonan->status],
            ], 422);
        }

        DB::beginTransaction();

        try {
            $statusLama = $permohonan->status;
            $statusBaru = Permohonan::STATUS_DIDISPOSISIKAN;

            $permohonan->status      = $statusBaru;
            $permohonan->operator_id = $request->user()->id;
            $permohonan->save();

            $catatan = $request->input('catatan', 'Permohonan diteruskan ke Petugas Tata Ruang.');

            $permohonan->recordHistory(
                userId:     $request->user()->id,
                statusLama: $statusLama,
                statusBaru: $statusBaru,
                catatan:    $catatan
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Permohonan berhasil diteruskan ke Petugas.',
                'data'    => ['permohonan' => $permohonan->fresh(['operator', 'histories.aktor'])],
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal meneruskan permohonan.',
                'errors'  => ['exception' => $e->getMessage()],
            ], 500);
        }
    }

    /**
     * PUT /api/operator/layanan/{jenis_perizinan}
     *
     * Update informasi layanan publik (deskripsi, tentang, alur).
     * Digunakan oleh Operator di halaman Kelola Informasi Layanan.
     */
    public function updateLayanan(Request $request, JenisPerizinan $jenisPerizinan): JsonResponse
    {
        DB::beginTransaction();

        try {
            if ($request->has('deskripsi'))  $jenisPerizinan->deskripsi = $request->deskripsi;
            if ($request->has('tentang'))    $jenisPerizinan->tentang   = $request->tentang;
            if ($request->has('alur'))       $jenisPerizinan->alur      = $request->alur;

            $jenisPerizinan->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Informasi layanan berhasil diperbarui.',
                'data'    => ['jenis_perizinan' => $jenisPerizinan->fresh()],
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui informasi layanan.',
                'errors'  => ['exception' => $e->getMessage()],
            ], 500);
        }
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Verifikator\CatatanKeputusanRequest;
use App\Http\Requests\Verifikator\VerifikasiKeputusanRequest;
use App\Models\Permohonan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VerifikatorController extends Controller
{
    /**
     * GET /api/verifikator/permohonan
     *
     * Melihat permohonan yang siap/sudah diverifikasi oleh Kabid / Kadis.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Permohonan::with(['pemohon', 'jenisPerizinan', 'operator', 'petugas', 'verifikator']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // Default filter: permohonan yang menunggu verifikasi atau sudah memiliki keputusan
            $query->whereIn('status', [
                Permohonan::STATUS_MENUNGGU_VERIFIKASI,
                Permohonan::STATUS_REVISI,
                Permohonan::STATUS_DISETUJUI,
                Permohonan::STATUS_DITOLAK,
                Permohonan::STATUS_SELESAI,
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
            'message' => 'Daftar permohonan untuk verifikator berhasil diambil.',
            'data'    => $permohonan,
        ]);
    }

    /**
     * GET /api/verifikator/permohonan/{id}
     *
     * Detail permohonan teknis & dokumen untuk ditinjau oleh Kabid/Kadis.
     */
    public function show(Permohonan $permohonan): JsonResponse
    {
        $permohonan->load([
            'pemohon',
            'jenisPerizinan',
            'operator',
            'petugas',
            'verifikator',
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
     * POST /api/verifikator/permohonan/{id}/verifikasi
     *
     * Keputusan verifikasi umum (setujui / tolak / revisi).
     */
    public function verifikasi(VerifikasiKeputusanRequest $request, Permohonan $permohonan): JsonResponse
    {
        $keputusan = $request->keputusan;
        $catatan   = $request->catatan_verifikator;

        switch ($keputusan) {
            case 'setujui':
                return $this->prosesSetujui($request, $permohonan, $catatan);
            case 'tolak':
                return $this->prosesTolak($request, $permohonan, $catatan);
            case 'revisi':
                return $this->prosesRevisi($request, $permohonan, $catatan);
            default:
                return response()->json([
                    'success' => false,
                    'message' => 'Keputusan verifikasi tidak valid.',
                ], 422);
        }
    }

    /**
     * POST /api/verifikator/permohonan/{id}/setujui
     *
     * Menyetujui permohonan perizinan (status: disetujui -> selesai).
     */
    public function setujui(CatatanKeputusanRequest $request, Permohonan $permohonan): JsonResponse
    {
        return $this->prosesSetujui($request, $permohonan, $request->catatan);
    }

    /**
     * POST /api/verifikator/permohonan/{id}/tolak
     *
     * Menolak permohonan perizinan (status: ditolak).
     */
    public function tolak(CatatanKeputusanRequest $request, Permohonan $permohonan): JsonResponse
    {
        return $this->prosesTolak($request, $permohonan, $request->catatan);
    }

    /**
     * POST /api/verifikator/permohonan/{id}/revisi
     *
     * Mengembalikan permohonan untuk revisi (status: revisi).
     */
    public function revisi(CatatanKeputusanRequest $request, Permohonan $permohonan): JsonResponse
    {
        return $this->prosesRevisi($request, $permohonan, $request->catatan);
    }

    /*
    |--------------------------------------------------------------------------
    | Internal Processors
    |--------------------------------------------------------------------------
    */

    private function prosesSetujui(Request $request, Permohonan $permohonan, ?string $catatan): JsonResponse
    {
        DB::beginTransaction();

        try {
            $statusLama = $permohonan->status;
            $statusBaru = Permohonan::STATUS_DISETUJUI;

            $permohonan->status              = $statusBaru;
            $permohonan->catatan_verifikator = $catatan ?? $permohonan->catatan_verifikator;
            $permohonan->verifikator_id      = $request->user()->id;
            $permohonan->tanggal_keputusan   = now();
            $permohonan->save();

            $auditMsg = "Permohonan DISETUJUI oleh Verifikator (Kabid/Kadis).";
            if ($catatan) {
                $auditMsg .= " Catatan: " . $catatan;
            }

            $permohonan->recordHistory(
                userId:     $request->user()->id,
                statusLama: $statusLama,
                statusBaru: $statusBaru,
                catatan:    $auditMsg
            );

            // Transisi otomatis dari disetujui ke selesai untuk menutup workflow
            $permohonan->status = Permohonan::STATUS_SELESAI;
            $permohonan->save();

            $permohonan->recordHistory(
                userId:     $request->user()->id,
                statusLama: Permohonan::STATUS_DISETUJUI,
                statusBaru: Permohonan::STATUS_SELESAI,
                catatan:    "Status permohonan otomatis diperbarui menjadi SELESAI."
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Permohonan berhasil disetujui dan diselesaikan.',
                'data'    => ['permohonan' => $permohonan->fresh(['verifikator', 'histories.aktor'])],
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyetujui permohonan.',
                'errors'  => ['exception' => $e->getMessage()],
            ], 500);
        }
    }

    private function prosesTolak(Request $request, Permohonan $permohonan, ?string $catatan): JsonResponse
    {
        DB::beginTransaction();

        try {
            $statusLama = $permohonan->status;
            $statusBaru = Permohonan::STATUS_DITOLAK;

            $permohonan->status              = $statusBaru;
            $permohonan->catatan_verifikator = $catatan ?? $permohonan->catatan_verifikator;
            $permohonan->verifikator_id      = $request->user()->id;
            $permohonan->tanggal_keputusan   = now();
            $permohonan->save();

            $auditMsg = "Permohonan DITOLAK oleh Verifikator (Kabid/Kadis).";
            if ($catatan) {
                $auditMsg .= " Alasan: " . $catatan;
            }

            $permohonan->recordHistory(
                userId:     $request->user()->id,
                statusLama: $statusLama,
                statusBaru: $statusBaru,
                catatan:    $auditMsg
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Permohonan telah ditolak.',
                'data'    => ['permohonan' => $permohonan->fresh(['verifikator', 'histories.aktor'])],
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal menolak permohonan.',
                'errors'  => ['exception' => $e->getMessage()],
            ], 500);
        }
    }

    private function prosesRevisi(Request $request, Permohonan $permohonan, ?string $catatan): JsonResponse
    {
        DB::beginTransaction();

        try {
            $statusLama = $permohonan->status;
            $statusBaru = Permohonan::STATUS_REVISI;

            $permohonan->status              = $statusBaru;
            $permohonan->catatan_verifikator = $catatan ?? $permohonan->catatan_verifikator;
            $permohonan->verifikator_id      = $request->user()->id;
            $permohonan->tanggal_keputusan   = now();
            $permohonan->save();

            $auditMsg = "Permohonan dikembalikan untuk REVISI oleh Verifikator.";
            if ($catatan) {
                $auditMsg .= " Catatan revisi: " . $catatan;
            }

            $permohonan->recordHistory(
                userId:     $request->user()->id,
                statusLama: $statusLama,
                statusBaru: $statusBaru,
                catatan:    $auditMsg
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Permohonan berhasil dikembalikan untuk revisi.',
                'data'    => ['permohonan' => $permohonan->fresh(['verifikator', 'histories.aktor'])],
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengembalikan permohonan untuk revisi.',
                'errors'  => ['exception' => $e->getMessage()],
            ], 500);
        }
    }
}

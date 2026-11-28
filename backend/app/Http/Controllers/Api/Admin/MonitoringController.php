<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permohonan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    /**
     * GET /api/admin/monitoring
     *
     * Monitoring seluruh permohonan, status, pemohon, operator, petugas, verifikator,
     * serta statistik waktu proses dan riwayat aktivitas.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Permohonan::with([
            'pemohon',
            'jenisPerizinan',
            'operator',
            'petugas',
            'verifikator',
            'histories.aktor',
        ]);

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter jenis perizinan
        if ($request->filled('jenis_perizinan_id')) {
            $query->where('jenis_perizinan_id', $request->jenis_perizinan_id);
        }

        // Filter rentang tanggal pengajuan
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_pengajuan', [$request->start_date, $request->end_date]);
        }

        // Search: nomor permohonan, nama pemohon, NIK, jenis perizinan
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_permohonan', 'like', "%{$search}%")
                  ->orWhereHas('jenisPerizinan', function ($j) use ($search) {
                      $j->where('nama', 'like', "%{$search}%")
                        ->orWhere('kode', 'like', "%{$search}%");
                  })
                  ->orWhereHas('pemohon', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%");
                  });
            });
        }

        $permohonanList = $query->latest()->paginate(15);

        // Tambahkan hitungan durasi proses per permohonan (dalam hari)
        $permohonanList->getCollection()->transform(function ($p) {
            $createdDate = $p->tanggal_pengajuan ?? $p->created_at;
            $finishedDate= $p->tanggal_keputusan ?? now();

            $p->waktu_proses_hari = round($createdDate->diffInDays($finishedDate, false), 1);
            return $p;
        });

        return response()->json([
            'success' => true,
            'message' => 'Data monitoring permohonan berhasil diambil.',
            'data'    => $permohonanList,
        ]);
    }

    /**
     * DELETE /api/admin/monitoring/{id}
     *
     * Menghapus permohonan beserta file terkait.
     */
    public function destroy($id): JsonResponse
    {
        $permohonan = Permohonan::with('dokumen')->findOrFail($id);

        try {
            // Hapus file surat terbit
            if ($permohonan->file_surat_terbit && \Storage::disk('public')->exists($permohonan->file_surat_terbit)) {
                \Storage::disk('public')->delete($permohonan->file_surat_terbit);
            }

            // Hapus file hasil survey
            if ($permohonan->file_hasil_survey && \Storage::disk('public')->exists($permohonan->file_hasil_survey)) {
                \Storage::disk('public')->delete($permohonan->file_hasil_survey);
            }

            // Hapus semua dokumen fisik
            foreach ($permohonan->dokumen as $dok) {
                if ($dok->file_path && \Storage::disk('public')->exists($dok->file_path)) {
                    \Storage::disk('public')->delete($dok->file_path);
                }
            }

            $permohonan->delete();

            return response()->json([
                'success' => true,
                'message' => 'Permohonan berhasil dihapus permanen.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus permohonan: ' . $e->getMessage(),
            ], 500);
        }
    }
    /**
     * GET /api/admin/monitoring/{id}
     *
     * Detail monitoring permohonan.
     */
    public function show($id): JsonResponse
    {
        $permohonan = Permohonan::with([
            'pemohon',
            'jenisPerizinan',
            'operator',
            'petugas',
            'verifikator',
            'dokumen',
            'histories.aktor',
            'krkTerkait'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail monitoring permohonan berhasil diambil.',
            'data'    => $permohonan,
        ]);
    }
}

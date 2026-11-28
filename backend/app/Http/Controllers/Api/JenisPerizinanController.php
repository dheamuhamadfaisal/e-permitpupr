<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JenisPerizinan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JenisPerizinanController extends Controller
{
    /**
     * GET /api/jenis-perizinan
     *
     * Daftar jenis perizinan AKTIF untuk semua user yang sudah login.
     * Digunakan oleh Pemohon saat membuat permohonan baru.
     *
     * Authentication: auth:sanctum (semua role)
     * Tidak memerlukan role:admin
     *
     * Response:
     * {
     *   "success": true,
     *   "message": "Daftar jenis perizinan berhasil diambil.",
     *   "data": [
     *     { "id": 1, "kode": "KRK", "nama": "Keterangan Rencana Kota", ... },
     *     { "id": 2, "kode": "SITEPLAN", "nama": "Site Plan", ... }
     *   ]
     * }
     */
    public function index(Request $request): JsonResponse
    {
        $query = JenisPerizinan::query();

        if (!$request->boolean('all')) {
            $query->aktif();
        }

        $jenisPerizinan = $query->orderBy('kode')
            ->get([
                'id',
                'kode',
                'nama',
                'deskripsi',
                'tentang',
                'persyaratan',
                'alur',
                'estimasi_waktu',
                'max_file_size_mb',
                'status',
                'logo',
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Daftar jenis perizinan berhasil diambil.',
            'data'    => $jenisPerizinan,
        ]);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InformasiLayanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class InformasiLayananController extends Controller
{
    /**
     * GET /api/informasi-layanan
     * Mengambil daftar informasi layanan publik (8 item static).
     */
    public function index(): JsonResponse
    {
        $data = InformasiLayanan::orderBy('id')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar informasi layanan publik berhasil diambil.',
            'data'    => $data,
        ]);
    }

    /**
     * PUT /api/operator/informasi-layanan/{id}
     * Operator mengupdate informasi layanan (deskripsi, tentang, alur).
     */
    public function update(Request $request, $id): JsonResponse
    {
        $layanan = InformasiLayanan::find($id);

        if (!$layanan) {
            return response()->json([
                'success' => false,
                'message' => 'Informasi layanan tidak ditemukan.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'deskripsi' => 'nullable|string',
            'tentang'   => 'nullable|string',
            'alur'      => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        if ($request->has('deskripsi')) {
            $layanan->deskripsi = $request->deskripsi;
        }
        if ($request->has('tentang')) {
            $layanan->tentang = $request->tentang;
        }
        if ($request->has('alur')) {
            $layanan->alur = $request->alur;
        }

        $layanan->save();

        return response()->json([
            'success' => true,
            'message' => 'Informasi layanan berhasil diperbarui.',
            'data'    => [
                'informasi_layanan' => $layanan
            ],
        ]);
    }
}

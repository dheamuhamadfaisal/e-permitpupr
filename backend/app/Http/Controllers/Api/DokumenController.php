<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dokumen\StoreDokumenRequest;
use App\Models\Permohonan;
use App\Models\PermohonanDokumen;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DokumenController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Helper: Ownership Check
    |--------------------------------------------------------------------------
    */

    /**
     * Pastikan permohonan milik pemohon yang sedang login.
     * Return JSON 404 jika bukan miliknya (tampak seperti not found, bukan forbidden —
     * untuk mencegah enumeration attack).
     */
    private function checkOwnership(Request $request, Permohonan $permohonan): ?JsonResponse
    {
        if ($permohonan->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Permohonan tidak ditemukan.',
            ], 404);
        }

        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | Endpoints
    |--------------------------------------------------------------------------
    */

    /**
     * GET /api/permohonan/{permohonan}/dokumen
     *
     * Daftar semua dokumen yang sudah diupload untuk permohonan ini.
     * Hanya pemilik permohonan yang boleh mengakses.
     */
    public function index(Request $request, Permohonan $permohonan): JsonResponse
    {
        if ($error = $this->checkOwnership($request, $permohonan)) {
            return $error;
        }

        $dokumen = $permohonan->dokumen()->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar dokumen berhasil diambil.',
            'data'    => [
                'permohonan_id'     => $permohonan->id,
                'nomor_permohonan'  => $permohonan->nomor_permohonan,
                'total_dokumen'     => $dokumen->count(),
                'dokumen'           => $dokumen,
            ],
        ]);
    }

    /**
     * POST /api/permohonan/{permohonan}/dokumen
     *
     * Upload dokumen persyaratan.
     *
     * ATURAN:
     * - Hanya pemilik permohonan
     * - Hanya saat status: draft atau tidak_lengkap
     * - Tipe: pdf, jpg, jpeg, png — Maks: 5 MB
     * - Nama file disimpan menggunakan UUID (mencegah path traversal)
     */
    public function store(StoreDokumenRequest $request, Permohonan $permohonan): JsonResponse
    {
        if ($error = $this->checkOwnership($request, $permohonan)) {
            return $error;
        }

        // Hanya boleh upload saat status draft atau tidak_lengkap
        if (!$permohonan->isEditableByPemohon()) {
            return response()->json([
                'success' => false,
                'message' => 'Dokumen tidak dapat diupload pada status permohonan saat ini.',
                'data'    => ['status' => $permohonan->status],
            ], 422);
        }

        DB::beginTransaction();

        try {
            if ($request->has('link_url') && $request->filled('link_url')) {
                $dokumen = PermohonanDokumen::create([
                    'permohonan_id'     => $permohonan->id,
                    'jenis_dokumen'     => $request->jenis_dokumen,
                    'nama_file'         => 'Link Google Drive',
                    'path'              => $request->link_url,
                    'mime_type'         => 'url',
                    'ukuran'            => 0,
                    'status_verifikasi' => PermohonanDokumen::STATUS_PENDING,
                    'catatan'           => null,
                ]);
            } else {
                $file      = $request->file('file');
                $extension = $file->getClientOriginalExtension();

                // Simpan dengan nama UUID agar aman dari path traversal & nama duplikat
                $filename  = Str::uuid() . '.' . $extension;
                $folder    = 'dokumen/' . $permohonan->id;
                $path      = $file->storeAs($folder, $filename, 'public');

                $dokumen = PermohonanDokumen::create([
                    'permohonan_id'     => $permohonan->id,
                    'jenis_dokumen'     => $request->jenis_dokumen,
                    'nama_file'         => $file->getClientOriginalName(),
                    'path'              => $path,
                    'mime_type'         => $file->getMimeType(),
                    'ukuran'            => $file->getSize(),
                    'status_verifikasi' => PermohonanDokumen::STATUS_PENDING,
                    'catatan'           => null,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Dokumen berhasil diupload.',
                'data'    => ['dokumen' => $dokumen],
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();

            // Hapus file yang sudah terupload jika DB gagal
            if (isset($path)) {
                Storage::disk('public')->delete($path);
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupload dokumen.',
                'errors'  => ['exception' => $e->getMessage()],
            ], 500);
        }
    }

    /**
     * DELETE /api/permohonan/{permohonan}/dokumen/{dokumen}
     *
     * Hapus dokumen yang sudah diupload.
     *
     * ATURAN:
     * - Hanya pemilik permohonan
     * - Hanya saat status: draft atau tidak_lengkap
     * - Dokumen harus milik permohonan yang bersangkutan
     * - File fisik ikut dihapus dari storage
     */
    public function destroy(
        Request $request,
        Permohonan $permohonan,
        PermohonanDokumen $dokumen
    ): JsonResponse {
        if ($error = $this->checkOwnership($request, $permohonan)) {
            return $error;
        }

        // Pastikan dokumen memang milik permohonan ini (bukan permohonan lain)
        if ($dokumen->permohonan_id !== $permohonan->id) {
            return response()->json([
                'success' => false,
                'message' => 'Dokumen tidak ditemukan.',
            ], 404);
        }

        // Hanya boleh hapus saat status draft atau tidak_lengkap
        if (!$permohonan->isEditableByPemohon()) {
            return response()->json([
                'success' => false,
                'message' => 'Dokumen tidak dapat dihapus pada status permohonan saat ini.',
                'data'    => ['status' => $permohonan->status],
            ], 422);
        }

        DB::beginTransaction();

        try {
            // Hapus file fisik dari storage
            Storage::disk('public')->delete($dokumen->path);

            $dokumen->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Dokumen berhasil dihapus.',
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus dokumen.',
                'errors'  => ['exception' => $e->getMessage()],
            ], 500);
        }
    }
}

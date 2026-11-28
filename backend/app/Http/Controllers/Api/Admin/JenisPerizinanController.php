<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreJenisPerizinanRequest;
use App\Http\Requests\Admin\UpdateJenisPerizinanRequest;
use App\Models\JenisPerizinan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class JenisPerizinanController extends Controller
{
    /**
     * GET /api/admin/jenis-perizinan
     *
     * Daftar semua jenis perizinan.
     * Filter opsional: ?status=aktif&search=imb
     */
    public function index(Request $request): JsonResponse
    {
        $query = JenisPerizinan::query();

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter pencarian: kode atau nama
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%");
            });
        }

        $data = $query->latest()->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Daftar jenis perizinan berhasil diambil.',
            'data'    => $data,
        ]);
    }

    /**
     * GET /api/admin/jenis-perizinan/{id}
     *
     * Detail satu jenis perizinan.
     */
    public function show(JenisPerizinan $jenisPerizinan): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail jenis perizinan berhasil diambil.',
            'data'    => ['jenis_perizinan' => $jenisPerizinan],
        ]);
    }

    /**
     * POST /api/admin/jenis-perizinan
     *
     * Membuat jenis perizinan baru.
     */
    public function store(StoreJenisPerizinanRequest $request): JsonResponse
    {
        DB::beginTransaction();

        try {
            $logoPath = null;
            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('logos', 'public');
            }

            $jenisPerizinan = JenisPerizinan::create([
                'kode'           => strtoupper($request->kode),
                'nama'           => $request->nama,
                'deskripsi'      => $request->deskripsi,
                'persyaratan'    => $request->persyaratan ?? [],
                'estimasi_waktu' => $request->estimasi_waktu ?? 14,
                'max_file_size_mb' => $request->max_file_size_mb ?? 5,
                'status'         => $request->status ?? 'aktif',
                'logo'           => $logoPath,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Jenis perizinan berhasil dibuat.',
                'data'    => ['jenis_perizinan' => $jenisPerizinan],
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat jenis perizinan.',
                'errors'  => ['exception' => $e->getMessage()],
            ], 500);
        }
    }

    /**
     * PUT /api/admin/jenis-perizinan/{id}
     *
     * Update jenis perizinan.
     * Semua field opsional (partial update).
     */
    public function update(UpdateJenisPerizinanRequest $request, JenisPerizinan $jenisPerizinan): JsonResponse
    {
        DB::beginTransaction();

        try {
            if ($request->filled('kode'))           $jenisPerizinan->kode           = strtoupper($request->kode);
            if ($request->filled('nama'))           $jenisPerizinan->nama           = $request->nama;
            if ($request->has('deskripsi'))         $jenisPerizinan->deskripsi      = $request->deskripsi;
            if ($request->has('persyaratan'))       $jenisPerizinan->persyaratan    = $request->persyaratan;
            if ($request->filled('estimasi_waktu')) $jenisPerizinan->estimasi_waktu = $request->estimasi_waktu;
            if ($request->filled('max_file_size_mb')) $jenisPerizinan->max_file_size_mb = $request->max_file_size_mb;
            if ($request->filled('status'))         $jenisPerizinan->status         = $request->status;

            if ($request->hasFile('logo')) {
                // Hapus logo lama jika ada
                if ($jenisPerizinan->logo) {
                    Storage::disk('public')->delete($jenisPerizinan->logo);
                }
                $jenisPerizinan->logo = $request->file('logo')->store('logos', 'public');
            }

            $jenisPerizinan->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Jenis perizinan berhasil diperbarui.',
                'data'    => ['jenis_perizinan' => $jenisPerizinan->fresh()],
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui jenis perizinan.',
                'errors'  => ['exception' => $e->getMessage()],
            ], 500);
        }
    }

    /**
     * DELETE /api/admin/jenis-perizinan/{id}
     *
     * Menghapus jenis perizinan.
     * Catatan: Jika sudah ada permohonan yang menggunakan jenis ini,
     * pertimbangkan untuk menonaktifkan (status = nonaktif) daripada menghapus.
     */
    public function destroy(JenisPerizinan $jenisPerizinan): JsonResponse
    {
        DB::beginTransaction();

        try {
            if ($jenisPerizinan->logo) {
                Storage::disk('public')->delete($jenisPerizinan->logo);
            }
            $jenisPerizinan->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Jenis perizinan berhasil dihapus.',
            ]);

        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            if ($e->getCode() === '23000') {
                return response()->json([
                    'success' => false,
                    'message' => 'Jenis Perizinan ini tidak bisa dihapus karena masih terhubung dengan riwayat permohonan warga. Silakan ubah statusnya menjadi Nonaktif (lewat tombol saklar) untuk menyembunyikannya.',
                ], 400);
            }
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus jenis perizinan.',
                'errors'  => ['exception' => $e->getMessage()],
            ], 500);
        }
    }
}

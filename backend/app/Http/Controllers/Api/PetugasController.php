<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Permohonan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PetugasController extends Controller
{
    /**
     * GET /api/petugas/permohonan
     *
     * Daftar permohonan yang perlu/sedang diproses oleh Bidang Tata Ruang.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Permohonan::with(['pemohon', 'jenisPerizinan', 'petugas', 'krkTerkait']);

        // Filter berdasarkan Jenis Perizinan (KRK / SITEPLAN)
        if ($request->filled('jenis')) {
            $jenisKode = strtoupper($request->jenis);
            $query->whereHas('jenisPerizinan', fn($j) => $j->where('kode', $jenisKode));
        }

        // Filter berdasarkan Status
        if ($request->filled('status')) {
            $status = strtolower($request->status);
            if ($status === 'diajukan') {
                $query->whereIn('status', [
                    Permohonan::STATUS_DIAJUKAN,
                    Permohonan::STATUS_DALAM_VALIDASI_KELENGKAPAN,
                    Permohonan::STATUS_PEMERIKSAAN_ADMINISTRASI,
                ]);
            } elseif ($status === 'perlu_kunjungan_lapangan' || $status === 'survey') {
                $query->whereIn('status', [
                    Permohonan::STATUS_PERLU_KUNJUNGAN_LAPANGAN,
                    Permohonan::STATUS_SURVEY,
                ]);
            } elseif ($status === 'dalam_analisis' || $status === 'rekomendasi') {
                $query->whereIn('status', [
                    Permohonan::STATUS_DALAM_ANALISIS,
                    Permohonan::STATUS_SIAP_TERBIT,
                    Permohonan::STATUS_REKOMENDASI,
                    Permohonan::STATUS_PEMERIKSAAN_TEKNIS,
                    Permohonan::STATUS_MENUNGGU_VERIFIKASI,
                ]);
            } elseif ($status === 'terbit' || $status === 'disetujui') {
                $query->whereIn('status', [
                    Permohonan::STATUS_TERBIT,
                    Permohonan::STATUS_SELESAI,
                    Permohonan::STATUS_DISETUJUI,
                ]);
            } elseif ($status === 'perlu_revisi' || $status === 'revisi') {
                $query->whereIn('status', [
                    Permohonan::STATUS_PERLU_REVISI,
                    Permohonan::STATUS_TIDAK_LENGKAP,
                ]);
            } elseif ($status === 'ditolak_permanen' || $status === 'ditolak') {
                $query->whereIn('status', [
                    Permohonan::STATUS_DITOLAK_PERMANEN,
                    Permohonan::STATUS_DITOLAK,
                ]);
            } else {
                $query->where('status', $status);
            }
        } else {
            // Tampilkan semua permohonan yang bukan DRAFT (telah diajukan oleh pemohon)
            $query->where('status', '!=', Permohonan::STATUS_DRAFT);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_permohonan', 'like', "%{$search}%")
                  ->orWhereHas('pemohon', fn($u) => $u->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('jenisPerizinan', fn($j) => $j->where('nama', 'like', "%{$search}%")->orWhere('kode', 'like', "%{$search}%"));
            });
        }

        $permohonan = $query->latest()->paginate(50);

        return response()->json([
            'success' => true,
            'message' => 'Daftar permohonan untuk Bidang Tata Ruang berhasil diambil.',
            'data'    => $permohonan,
        ]);
    }

    /**
     * GET /api/petugas/permohonan/{id}
     */
    public function show(Permohonan $permohonan): JsonResponse
    {
        $permohonan->load([
            'pemohon',
            'jenisPerizinan',
            'petugas',
            'krkTerkait',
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
     * GET /api/petugas/arsip
     *
     * Daftar arsip permohonan (survei selesai & surat terbit).
     */
    public function arsip(Request $request): JsonResponse
    {
        $query = Permohonan::with(['pemohon', 'jenisPerizinan', 'petugas']);

        $kategori = $request->get('kategori', 'survei'); // survei | terbit
        $periode = $request->get('periode', 'semua'); // hari_ini | minggu_ini | bulan_ini | semua

        if ($kategori === 'terbit') {
            $query->whereIn('status', [Permohonan::STATUS_TERBIT, Permohonan::STATUS_SELESAI, Permohonan::STATUS_DISETUJUI]);
        } else {
            // survei (yang sudah ada hasil survey)
            $query->whereNotNull('hasil_survey');
        }

        if ($periode === 'hari_ini') {
            $query->whereDate('updated_at', today());
        } elseif ($periode === 'minggu_ini') {
            $query->where('updated_at', '>=', now()->subDays(7));
        } elseif ($periode === 'bulan_ini') {
            $query->where('updated_at', '>=', now()->subDays(30));
        }

        // Filter berdasarkan Jenis Perizinan (KRK / SITEPLAN)
        if ($request->filled('jenis')) {
            $jenisKode = strtoupper($request->jenis);
            $query->whereHas('jenisPerizinan', fn($j) => $j->where('kode', $jenisKode));
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_permohonan', 'like', "%{$search}%")
                  ->orWhereHas('pemohon', fn($u) => $u->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('jenisPerizinan', fn($j) => $j->where('nama', 'like', "%{$search}%")->orWhere('kode', 'like', "%{$search}%"));
            });
        }

        $arsip = $query->latest('updated_at')->paginate(50);

        return response()->json([
            'success' => true,
            'message' => 'Data arsip petugas berhasil diambil.',
            'data'    => $arsip,
        ]);
    }

    /**
     * POST /api/petugas/permohonan/{id}/validasi-kelengkapan
     *
     * Validasi kelengkapan berkas oleh Bidang Tata Ruang.
     * ACC → Lanjut ke Kunjungan Lapangan (Siteplan/KRK survey) atau Analisis.
     * TOLAK → Jalankan Logika Revisi / Tolak Permanen (Wajib catatan & field_bermasalah).
     */
    public function validasiKelengkapan(Request $request, Permohonan $permohonan): JsonResponse
    {
        $request->validate([
            'keputusan'        => 'required|in:acc,tolak',
            'butuh_kunjungan'  => 'nullable|boolean',
            'catatan'          => 'required_if:keputusan,tolak|nullable|string',
            'field_bermasalah' => 'required_if:keputusan,tolak|nullable',
            'jenis_penolakan'  => 'nullable|in:revisi,permanen',
        ]);

        DB::beginTransaction();

        try {
            $user = $request->user();
            $statusLama = $permohonan->status;

            if ($request->keputusan === 'acc') {
                $isSiteplan = optional($permohonan->jenisPerizinan)->kode === 'SITEPLAN';
                $butuhKunjungan = $isSiteplan || $request->boolean('butuh_kunjungan');

                $statusBaru = $butuhKunjungan
                    ? Permohonan::STATUS_PERLU_KUNJUNGAN_LAPANGAN
                    : Permohonan::STATUS_DALAM_ANALISIS;

                $permohonan->status     = $statusBaru;
                $permohonan->petugas_id = $user->id;
                $permohonan->save();

                $permohonan->recordHistory(
                    userId:     $user->id,
                    statusLama: $statusLama,
                    statusBaru: $statusBaru,
                    catatan:    "Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: {$statusBaru}"
                );

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Validasi kelengkapan berkas disetujui (ACC).',
                    'data'    => ['permohonan' => $permohonan->fresh(['jenisPerizinan', 'histories.aktor'])],
                ]);
            } else {
                // TOLAK: Jalankan Logika Revisi / Tolak Permanen (Bagian 7 SOP)
                if (empty($request->catatan) || empty($request->field_bermasalah)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Catatan penolakan dan daftar field bermasalah wajib diisi saat menolak permohonan.',
                    ], 422);
                }

                $statusAkhir = $permohonan->tanganiPenolakan(
                    validatorId:     $user->id,
                    catatan:         $request->catatan,
                    fieldBermasalah: $request->field_bermasalah,
                    jenisPenolakan:  $request->jenis_penolakan
                );

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => $statusAkhir === Permohonan::STATUS_PERLU_REVISI
                        ? 'Permohonan dikembalikan ke pemohon untuk revisi (Percobaan Ke-1).'
                        : 'Permohonan ditolak secara permanen (Percobaan Ke-2). Form dikunci.',
                    'data'    => ['permohonan' => $permohonan->fresh(['jenisPerizinan', 'histories.aktor'])],
                ]);
            }

        } catch (\Throwable $e) {
            DB::rollBack();
            \Log::error('Validasi kelengkapan error: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses validasi kelengkapan berkas.',
                'errors'  => ['exception' => $e->getMessage()],
            ], 500);
        }
    }

    /**
     * POST /api/petugas/permohonan/{id}/kunjungan-lapangan
     *
     * Input hasil kunjungan lapangan & beralih ke DALAM_ANALISIS.
     */
    public function kunjunganLapangan(Request $request, Permohonan $permohonan): JsonResponse
    {
        $request->validate([
            'hasil_survey' => 'required|string',
            'file_survey'  => 'nullable|file|mimes:pdf|max:10240', // Max 10MB
        ]);

        DB::beginTransaction();

        try {
            $statusLama = $permohonan->status;
            $statusBaru = Permohonan::STATUS_DALAM_ANALISIS;

            if ($request->hasFile('file_survey')) {
                if ($permohonan->file_hasil_survey) {
                    Storage::disk('public')->delete($permohonan->file_hasil_survey);
                }
                $path = $request->file('file_survey')->store('survey_files', 'public');
                $permohonan->file_hasil_survey = $path;
            }

            $permohonan->status       = $statusBaru;
            $permohonan->hasil_survey = $request->hasil_survey;
            $permohonan->petugas_id   = $request->user()->id;
            $permohonan->save();

            $permohonan->recordHistory(
                userId:     $request->user()->id,
                statusLama: $statusLama,
                statusBaru: $statusBaru,
                catatan:    "Kunjungan lapangan selesai. Hasil: {$request->hasil_survey}"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Hasil kunjungan lapangan berhasil disimpan.',
                'data'    => ['permohonan' => $permohonan->fresh(['histories.aktor'])],
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan kunjungan lapangan.',
                'errors'  => ['exception' => $e->getMessage()],
            ], 500);
        }
    }

    /**
     * POST /api/petugas/permohonan/{id}/analisis
     *
     * Analisis hasil kunjungan / kesesuaian berkas.
     * ACC → Lanjut draft/terbit.
     * TOLAK → Logika Revisi / Tolak Permanen.
     */
    public function analisis(Request $request, Permohonan $permohonan): JsonResponse
    {
        $request->validate([
            'keputusan'        => 'required|in:acc,tolak',
            'catatan'          => 'required_if:keputusan,tolak|nullable|string',
            'field_bermasalah' => 'nullable',
            'jenis_penolakan'  => 'nullable|in:revisi,permanen',
        ]);

        DB::beginTransaction();

        try {
            $user = $request->user();

            if ($request->keputusan === 'acc') {
                $statusLama = $permohonan->status;
                $statusBaru = Permohonan::STATUS_SIAP_TERBIT;
                
                $permohonan->catatan_teknis = $request->catatan ?? 'Analisis kesesuaian berkas disetujui.';
                $permohonan->status         = $statusBaru;
                $permohonan->petugas_id     = $user->id;
                $permohonan->save();

                $permohonan->recordHistory(
                    userId:     $user->id,
                    statusLama: $statusLama,
                    statusBaru: $statusBaru,
                    catatan:    "Analisis kesesuaian berkas ACC. Menunggu penerbitan surat."
                );

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Analisis data & kesesuaian berkas disetujui (ACC). Siap diterbitkan.',
                    'data'    => ['permohonan' => $permohonan->fresh(['histories.aktor'])],
                ]);
            } else {
                if (empty($request->catatan)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Catatan penolakan wajib diisi saat menolak permohonan.',
                    ], 422);
                }

                $statusAkhir = $permohonan->tanganiPenolakan(
                    validatorId:     $user->id,
                    catatan:         $request->catatan,
                    fieldBermasalah: $request->field_bermasalah ?? ['Analisis Kesesuaian'],
                    jenisPenolakan:  $request->jenis_penolakan
                );

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => $statusAkhir === Permohonan::STATUS_PERLU_REVISI
                        ? 'Permohonan dikembalikan ke pemohon untuk revisi (Percobaan Ke-1).'
                        : 'Permohonan ditolak secara permanen (Percobaan Ke-2). Form dikunci.',
                    'data'    => ['permohonan' => $permohonan->fresh(['histories.aktor'])],
                ]);
            }

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses analisis data.',
                'errors'  => ['exception' => $e->getMessage()],
            ], 500);
        }
    }

    /**
     * POST /api/petugas/permohonan/{id}/terbit
     *
     * Unggah draft & Penerbitan Surat Resmi KRK / Siteplan → Status TERBIT.
     */
    public function terbit(Request $request, Permohonan $permohonan): JsonResponse
    {
        $request->validate([
            'file_surat' => 'required|file|mimes:pdf|max:10240',
        ]);

        DB::beginTransaction();

        try {
            $statusLama = $permohonan->status;
            $statusBaru = Permohonan::STATUS_TERBIT;

            if ($request->hasFile('file_surat')) {
                if ($permohonan->file_surat_terbit) {
                    Storage::disk('public')->delete($permohonan->file_surat_terbit);
                }
                $path = $request->file('file_surat')->store('surat_terbit', 'public');
                $permohonan->file_surat_terbit = $path;
            }

            $permohonan->status            = $statusBaru;
            $permohonan->tanggal_keputusan = now();
            $permohonan->petugas_id        = $request->user()->id;
            $permohonan->save();

            $permohonan->recordHistory(
                userId:     $request->user()->id,
                statusLama: $statusLama,
                statusBaru: $statusBaru,
                catatan:    "Surat Resmi Perizinan berhasil diterbitkan (Status: TERBIT)."
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Surat perizinan berhasil diterbitkan.',
                'data'    => ['permohonan' => $permohonan->fresh(['histories.aktor'])],
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menerbitkan surat perizinan.',
                'errors'  => ['exception' => $e->getMessage()],
            ], 500);
        }
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckExpiredRevisi
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Temukan semua permohonan yang statusnya perlu_revisi dan batas waktunya sudah lewat
        $expiredPermohonan = \App\Models\Permohonan::where('status', \App\Models\Permohonan::STATUS_PERLU_REVISI)
            ->whereNotNull('batas_waktu_revisi')
            ->where('batas_waktu_revisi', '<', now())
            ->get();

        foreach ($expiredPermohonan as $p) {
            $p->status = \App\Models\Permohonan::STATUS_DITOLAK_PERMANEN;
            $p->tanggal_keputusan = now();
            $p->save();

            // Catat ke riwayat
            $p->recordHistory(
                userId: 1, // Sistem (atau gunakan ID admin/petugas tertentu jika ada)
                statusLama: \App\Models\Permohonan::STATUS_PERLU_REVISI,
                statusBaru: \App\Models\Permohonan::STATUS_DITOLAK_PERMANEN,
                catatan: "Penolakan Permanen Otomatis: Pemohon tidak melakukan perbaikan hingga batas waktu yang ditentukan habis."
            );
        }

        return $next($request);
    }
}

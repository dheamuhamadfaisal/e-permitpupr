<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Permohonan extends Model
{
    protected $table = 'permohonan';

    protected $fillable = [
        'nomor_permohonan',
        'user_id',
        'operator_id',
        'petugas_id',
        'verifikator_id',
        'jenis_perizinan_id',
        'krk_terkait_id',
        'nama_perusahaan',
        'nama_direktur',
        'no_hp_penanggung_jawab',
        'rencana_kegiatan',
        'alamat_lengkap',
        'luas_area',
        'tanggal_pengajuan',
        'tanggal_keputusan',
        'status',
        'percobaan_revisi',
        'batas_waktu_revisi',
        'catatan_penolakan',
        'field_bermasalah',
        'file_surat_terbit',
        'keterangan',
        'catatan_operator',
        'catatan_teknis',
        'hasil_survey',
        'file_hasil_survey',
        'rekomendasi_petugas',
        'catatan_verifikator',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
        'tanggal_keputusan' => 'datetime',
        'percobaan_revisi'   => 'integer',
        'batas_waktu_revisi' => 'datetime',
        'field_bermasalah'  => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | Status Constants (SOP Baru Bidang Tata Ruang PUPR Garut)
    |--------------------------------------------------------------------------
    */

    const STATUS_DRAFT                      = 'draft';
    const STATUS_DIAJUKAN                   = 'diajukan';
    const STATUS_DALAM_VALIDASI_KELENGKAPAN = 'dalam_validasi_kelengkapan';
    const STATUS_PERLU_KUNJUNGAN_LAPANGAN   = 'perlu_kunjungan_lapangan';
    const STATUS_DALAM_ANALISIS             = 'dalam_analisis';
    const STATUS_SIAP_TERBIT                = 'siap_terbit';
    const STATUS_TERBIT                     = 'terbit';
    const STATUS_PERLU_REVISI               = 'perlu_revisi';
    const STATUS_DITOLAK_PERMANEN           = 'ditolak_permanen';

    // Legacy status mappings for backward compatibility
    const STATUS_PEMERIKSAAN_ADMINISTRASI = 'dalam_validasi_kelengkapan';
    const STATUS_TIDAK_LENGKAP            = 'perlu_revisi';
    const STATUS_LENGKAP                  = 'dalam_validasi_kelengkapan';
    const STATUS_DIDISPOSISIKAN           = 'dalam_validasi_kelengkapan';
    const STATUS_PEMERIKSAAN_TEKNIS       = 'dalam_validasi_kelengkapan';
    const STATUS_SURVEY                   = 'perlu_kunjungan_lapangan';
    const STATUS_REKOMENDASI              = 'dalam_analisis';
    const STATUS_MENUNGGU_VERIFIKASI      = 'dalam_analisis';
    const STATUS_REVISI                   = 'perlu_revisi';
    const STATUS_DISETUJUI                = 'terbit';
    const STATUS_DITOLAK                  = 'ditolak_permanen';
    const STATUS_SELESAI                  = 'terbit';

    /*
    |--------------------------------------------------------------------------
    | Nomor Permohonan Generator
    |--------------------------------------------------------------------------
    */

    /**
     * Generate nomor permohonan otomatis.
     * Format: PM-YYYY-NNNNN  contoh: PM-2026-00001
     */
    public static function generateNomor(): string
    {
        $year   = now()->format('Y');
        $prefix = "PM-{$year}-";

        $last = self::where('nomor_permohonan', 'like', "{$prefix}%")
                    ->latest('id')
                    ->lockForUpdate()   // hindari race condition
                    ->first();

        $next = $last
            ? ((int) substr($last->nomor_permohonan, -5)) + 1
            : 1;

        return $prefix . str_pad($next, 5, '0', STR_PAD_LEFT);
    }

    /*
    |--------------------------------------------------------------------------
    | Helper Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Cek apakah permohonan masih bisa diedit oleh pemohon.
     * Pemohon hanya boleh edit saat: draft atau perlu_revisi (percobaan_revisi == 1).
     */
    public function isEditableByPemohon(): bool
    {
        return in_array($this->status, [
            self::STATUS_DRAFT,
            self::STATUS_PERLU_REVISI,
        ]);
    }

    /**
     * Cek apakah permohonan bisa diajukan/resubmit.
     */
    public function isSubmittable(): bool
    {
        return in_array($this->status, [
            self::STATUS_DRAFT,
            self::STATUS_PERLU_REVISI,
        ]);
    }

    /**
     * Logika Revisi / Tolak Permanen (Bagian 7 SOP Baru)
     */
    public function tanganiPenolakan(int $validatorId, string $catatan, $fieldBermasalah = [], ?string $jenisPenolakan = null): string
    {
        $statusLama = $this->status;
        $this->catatan_penolakan = $catatan;
        $this->field_bermasalah  = is_array($fieldBermasalah) ? $fieldBermasalah : [$fieldBermasalah];

        // Jika sudah direvisi 1 kali, otomatis tolak permanen, tidak bisa revisi lagi
        if ($this->percobaan_revisi >= 1) {
            $jenisPenolakan = 'permanen';
        }

        if ($jenisPenolakan === 'revisi' || ($jenisPenolakan === null && $this->percobaan_revisi == 0)) {
            $this->status           = self::STATUS_PERLU_REVISI;
            $this->percobaan_revisi = 1;
            
            // Set batas waktu revisi
            if ($statusLama === self::STATUS_DALAM_VALIDASI_KELENGKAPAN) {
                $this->batas_waktu_revisi = now()->addDays(2);
            } elseif ($statusLama === self::STATUS_DALAM_ANALISIS) {
                $this->batas_waktu_revisi = now()->addDays(5);
            } else {
                $this->batas_waktu_revisi = now()->addDays(2); // Default
            }
            
            $this->save();

            $this->recordHistory(
                userId:     $validatorId,
                statusLama: $statusLama,
                statusBaru: self::STATUS_PERLU_REVISI,
                catatan:    "Permohonan dikembalikan untuk direvisi. Catatan: {$catatan}"
            );

            return self::STATUS_PERLU_REVISI;
        } else {
            $this->status            = self::STATUS_DITOLAK_PERMANEN;
            $this->tanggal_keputusan = now();
            $this->save();

            $this->recordHistory(
                userId:     $validatorId,
                statusLama: $statusLama,
                statusBaru: self::STATUS_DITOLAK_PERMANEN,
                catatan:    "Penolakan Permanen. Permohonan Dikunci. Alasan: {$catatan}"
            );

            return self::STATUS_DITOLAK_PERMANEN;
        }
    }

    /**
     * Catat perubahan status ke tabel histories (audit trail).
     */
    public function recordHistory(int $userId, ?string $statusLama, string $statusBaru, ?string $catatan = null): void
    {
        $this->histories()->create([
            'user_id'     => $userId,
            'status_lama' => $statusLama,
            'status_baru' => $statusBaru,
            'catatan'     => $catatan,
        ]);

        // Kirim notifikasi ke pemohon apabila ada perubahan status
        try {
            $pemohon = $this->pemohon;
            if ($pemohon && $statusLama !== $statusBaru) {
                $statusFormatted = strtoupper(str_replace('_', ' ', $statusBaru));
                $title   = "Perubahan Status Permohonan #{$this->nomor_permohonan}";
                $message = "Status permohonan Anda kini: {$statusFormatted}.";
                if ($catatan) {
                    $message .= " Catatan: {$catatan}";
                }
                $pemohon->notify(new \App\Notifications\PermohonanStatusNotification($this, $title, $message));
            }
        } catch (\Throwable $e) {
            // Ignore notification errors to avoid breaking transactions
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    public function pemohon(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verifikator_id');
    }

    public function jenisPerizinan(): BelongsTo
    {
        return $this->belongsTo(JenisPerizinan::class);
    }

    public function krkTerkait(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class, 'krk_terkait_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(PermohonanHistory::class)->latest('created_at');
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(PermohonanDokumen::class);
    }
}

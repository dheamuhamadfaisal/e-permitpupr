<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class PermohonanDokumen extends Model
{
    protected $table = 'permohonan_dokumen';

    protected $fillable = [
        'permohonan_id',
        'jenis_dokumen',
        'nama_file',
        'path',
        'mime_type',
        'ukuran',
        'status_verifikasi',
        'catatan',
    ];

    protected $casts = [
        'ukuran' => 'integer',
    ];

    /**
     * Append url ke setiap response agar Flutter langsung bisa akses file.
     */
    protected $appends = ['url'];

    /*
    |--------------------------------------------------------------------------
    | Status Verifikasi Constants
    |--------------------------------------------------------------------------
    */

    const STATUS_PENDING  = 'pending';
    const STATUS_DITERIMA = 'diterima';
    const STATUS_DITOLAK  = 'ditolak';

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    /**
     * URL publik file — digunakan oleh Flutter untuk preview/download.
     */
    public function getUrlAttribute(): string
    {
        if (str_starts_with($this->path, 'http://') || str_starts_with($this->path, 'https://')) {
            return $this->path;
        }
        return Storage::disk('public')->url($this->path);
    }

    /**
     * Ukuran file dalam format yang mudah dibaca manusia.
     * Contoh: "1.23 MB", "256 KB"
     */
    public function getUkuranReadableAttribute(): string
    {
        $bytes = $this->ukuran;

        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 2) . ' MB';
        }

        if ($bytes >= 1024) {
            return round($bytes / 1024, 2) . ' KB';
        }

        return $bytes . ' B';
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisPerizinan extends Model
{
    /**
     * Nama tabel eksplisit karena tidak mengikuti konvensi plural Laravel.
     */
    protected $table = 'jenis_perizinan';

    protected $fillable = [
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
    ];

    protected $appends = ['logo_url'];

    /**
     * Cast persyaratan dan alur sebagai array agar JSON otomatis di-decode/encode.
     */
    protected $casts = [
        'persyaratan'    => 'array',
        'alur'           => 'array',
        'estimasi_waktu' => 'integer',
        'max_file_size_mb' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Hanya tampilkan jenis perizinan yang aktif.
     * Digunakan oleh pemohon saat membuat permohonan.
     */
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    /**
     * Dapatkan URL penuh untuk logo
     */
    public function getLogoUrlAttribute(): ?string
    {
        if ($this->logo) {
            return url('storage/' . $this->logo);
        }
        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    public function permohonan(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Permohonan::class);
    }
}

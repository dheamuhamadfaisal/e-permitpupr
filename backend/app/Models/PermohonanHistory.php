<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermohonanHistory extends Model
{
    protected $table = 'permohonan_histories';

    /**
     * Tabel ini tidak menggunakan updated_at — history bersifat immutable.
     */
    public $timestamps = false;

    protected $fillable = [
        'permohonan_id',
        'user_id',
        'status_lama',
        'status_baru',
        'catatan',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class);
    }

    /**
     * User yang melakukan perubahan status.
     */
    public function aktor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

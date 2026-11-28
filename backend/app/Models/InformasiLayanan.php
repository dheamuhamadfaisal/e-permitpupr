<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InformasiLayanan extends Model
{
    protected $table = 'informasi_layanan';

    protected $fillable = [
        'kode',
        'nama',
        'deskripsi',
        'tentang',
        'alur',
        'persyaratan',
    ];

    protected $casts = [
        'alur' => 'array',
        'persyaratan' => 'array',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ProfilDinas extends Model
{
    protected $table = 'profil_dinas';

    protected $fillable = [
        'nama_dinas',
        'sub_nama',
        'visi',
        'misi',
        'alamat',
        'telepon',
        'email',
        'foto',
    ];

    protected $casts = [
        'misi' => 'array',
    ];

    protected $appends = [
        'foto_url',
    ];

    public function getFotoUrlAttribute(): ?string
    {
        if ($this->foto) {
            return Storage::disk('public')->url($this->foto);
        }
        return null;
    }
}

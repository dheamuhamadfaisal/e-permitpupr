<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Berita extends Model
{
    protected $table = 'berita';

    protected $fillable = [
        'judul',
        'ringkasan',
        'konten',
        'kategori',
        'gambar',
        'link_url',
        'penulis_id',
    ];

    protected $appends = [
        'gambar_url',
    ];

    public function penulis(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penulis_id');
    }

    public function getGambarUrlAttribute(): ?string
    {
        if ($this->gambar) {
            return Storage::disk('public')->url($this->gambar);
        }
        return null;
    }
}

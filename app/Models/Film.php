<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_film',
        'gambar',
        'judul',
        'genre',
        'sutradara',
        'tahun_rilis',
        'sinopsis',
    ];

    public function getPosterUrlAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }

        if (file_exists(public_path('images/' . $this->gambar))) {
            return asset('images/' . $this->gambar);
        }

        return asset('storage/' . $this->gambar);
    }
}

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
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    protected $primaryKey = 'id_film';

    protected $guarded = [];

    protected $fillable = [
        'gambar',
        'judul',
        'genre',
        'sutradara',
        'tahun_rilis',
    ];
}

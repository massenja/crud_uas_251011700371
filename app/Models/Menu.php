<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $primaryKey = 'id_menu';

    protected $guarded = [];

    protected $fillable = [
        'gambar',
        'nama_menu',
        'kategori',
        'harga',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menus';
    protected $primaryKey = 'id_menu';

    protected $fillable = [
        'gambar',
        'nama_menu',
        'kategori',
        'harga',
        'deskripsi',
        'level_pedas',
    ];
}
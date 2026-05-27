<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Koleksi extends Model
{
    protected $fillable = [
        'user_id',
        'judul',
        'penulis',
        'genre',
        'gambar'
    ];
}
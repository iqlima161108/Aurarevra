<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Rating;
use App\Models\Peminjaman;
use Illuminate\Support\Str;

class Buku extends Model
{
    /*
    |--------------------------------------------------------------------------
    | TABLE
    |--------------------------------------------------------------------------
    */
    protected $table = 'buku';

    /*
    |--------------------------------------------------------------------------
    | PRIMARY KEY
    |--------------------------------------------------------------------------
    */
    protected $primaryKey = 'id_buku';

    public $incrementing = true;

    protected $keyType = 'int';

    /*
    |--------------------------------------------------------------------------
    | FILLABLE
    |--------------------------------------------------------------------------
    */
    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'cover',
        'deskripsi',
        'isi_buku',

        // STOK BUKU
        'stok',
    ];

    /*
    |--------------------------------------------------------------------------
    | TIMESTAMP
    |--------------------------------------------------------------------------
    */
    public $timestamps = false;

    /*
    |--------------------------------------------------------------------------
    | DEFAULT VALUE
    |--------------------------------------------------------------------------
    */
    protected $attributes = [
        'stok' => 10,
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI PEMINJAMAN
    |--------------------------------------------------------------------------
    */
    public function peminjaman()
    {
        return $this->hasMany(
            Peminjaman::class,
            'buku_id',
            'id_buku'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI RATING
    |--------------------------------------------------------------------------
    */
    public function ratings()
    {
        return $this->hasMany(
            Rating::class,
            'book_id',
            'id_buku'
        );
    }

    public function approvedRatings()
    {
        return $this->ratings()->where('status', 'disetujui');
    }

    public function getCoverUrlAttribute()
    {
        if (!$this->cover) {
            return asset('images/laskar-pelangi.jpeg');
        }

        if (Str::startsWith($this->cover, ['http://', 'https://', '/'])) {
            return $this->cover;
        }

        if (Str::startsWith($this->cover, ['images/', 'assets/'])) {
            return asset($this->cover);
        }

        return asset('storage/' . $this->cover);
    }

    public function getRatingRataRataAttribute()
    {
        return round((float) $this->approvedRatings()->avg('rating'), 1);
    }

    public function getIsiBacaAttribute()
    {
        if ($this->isi_buku) {
            return $this->isi_buku;
        }

        return trim(($this->deskripsi ?: 'Buku ini belum memiliki naskah lengkap.') . "\n\n" .
            'Bacaan digital Aurarevra untuk judul ini sedang disiapkan. Kamu tetap bisa membaca ringkasan, detail penulis, penerbit, dan informasi katalog yang tersedia.');
    }

    /*
    |--------------------------------------------------------------------------
    | CEK STOK
    |--------------------------------------------------------------------------
    */
    public function stokHabis()
    {
        return $this->stok <= 0;
    }

    /*
    |--------------------------------------------------------------------------
    | FORMAT STOK
    |--------------------------------------------------------------------------
    */
    public function getStatusStokAttribute()
    {
        if ($this->stok <= 0) {
            return 'Habis';
        }

        if ($this->stok <= 3) {
            return 'Hampir Habis';
        }

        return 'Tersedia';
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Denda extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'denda';

    // Primary key custom
    protected $primaryKey = 'id_denda';

    // Mass assignment
    protected $fillable = [
        'user_id',
        'buku_id',
        'peminjaman_id',
        'total_denda',
        'metode_pembayaran',
        'status_pembayaran',
        'admin_id',
        'bukti_pembayaran',
    ];

    /**
     * RELASI USER (pemilik denda)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * RELASI BUKU
     */
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }

    /**
     * RELASI PEMINJAMAN
     */
    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }

    /**
     * RELASI ADMIN (yang approve denda)
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
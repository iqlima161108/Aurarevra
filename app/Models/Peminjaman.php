<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Peminjaman extends Model
{
    public const DENDA_PER_HARI = 30000;

    protected $table = 'peminjaman';

    protected $primaryKey = 'id_pinjam';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'user_id',
        'buku_id',
        'tgl_peminjaman',
        'tgl_pengembalian',
        'tgl_dikembalikan',
        'status_peminjaman',
        'status_pengembalian',
        'admin_id',
        'catatan_admin',
        'denda_per_hari',
        'telat_hari',
        'denda_total',
        'status_denda',
    ];

    protected $casts = [
        'tgl_peminjaman' => 'date',
        'tgl_pengembalian' => 'date',
        'tgl_dikembalikan' => 'date',
    ];

    protected $attributes = [
        'denda_per_hari' => self::DENDA_PER_HARI,
        'telat_hari' => 0,
        'denda_total' => 0,
        'status_denda' => 'lunas',
    ];

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id', 'id_buku');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function hitungTelat(?Carbon $tanggalAktual = null): int
    {
        if (!$this->tgl_pengembalian) {
            return 0;
        }

        $tanggalAktual ??= $this->tgl_dikembalikan ?: now();

        return max(0, (int) $this->tgl_pengembalian->copy()->startOfDay()->diffInDays($tanggalAktual->copy()->startOfDay(), false));
    }

    public function hitungDenda(?Carbon $tanggalAktual = null): int
    {
        return $this->hitungTelat($tanggalAktual) * ($this->denda_per_hari ?: self::DENDA_PER_HARI);
    }

    public function getDendaBerjalanAttribute(): int
    {
        if ($this->status_peminjaman === 'dikembalikan') {
            return (int) $this->denda_total;
        }

        return $this->hitungDenda();
    }

    public function getTelatBerjalanAttribute(): int
    {
        if ($this->status_peminjaman === 'dikembalikan') {
            return (int) $this->telat_hari;
        }

        return $this->hitungTelat();
    }
}

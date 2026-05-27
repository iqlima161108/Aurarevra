<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Nama tabel
    protected $table = 'users';

    // Kolom yang boleh diisi
    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
        'foto',
    ];

    // Hidden field
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Cast
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function getFotoUrlAttribute()
    {
        if (!$this->foto) {
            return null;
        }

        if (Str::startsWith($this->foto, ['http://', 'https://', '/'])) {
            return $this->foto;
        }

        if (Str::startsWith($this->foto, ['images/', 'assets/'])) {
            return asset($this->foto);
        }

        return asset('storage/' . $this->foto);
    }
}

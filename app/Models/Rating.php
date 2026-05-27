<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $table = 'ratings';

    protected $fillable = [
        'user_id',
        'book_id',
        'rating',
        'review',
        'status',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI USER
    |--------------------------------------------------------------------------
    */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI BUKU
    |--------------------------------------------------------------------------
    */
    public function book()
    {
        return $this->belongsTo(
            Buku::class,
            'book_id',
            'id_buku'
        );
    }

    public function buku()
    {
        return $this->book();
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}

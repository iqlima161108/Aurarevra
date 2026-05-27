<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {

            $table->id('id_pinjam');

            // USER
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');

            // BUKU
            $table->foreignId('buku_id')
                ->constrained('buku', 'id_buku')
                ->onDelete('cascade');

            // TANGGAL
            $table->date('tgl_peminjaman');

            $table->date('tgl_pengembalian')
                ->nullable();

            // STATUS PEMINJAMAN
            $table->enum('status_peminjaman', [
                'menunggu',
                'dipinjam',
                'ditolak',
                'dikembalikan'
            ])->default('menunggu');

            // STATUS PENGEMBALIAN
            $table->enum('status_pengembalian', [
                'belum',
                'menunggu',
                'diterima',
                'ditolak'
            ])->default('belum');

            // ADMIN YANG MENYETUJUI
            $table->foreignId('admin_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // CATATAN ADMIN
            $table->text('catatan_admin')
                ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};

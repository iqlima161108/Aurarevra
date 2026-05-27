<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            if (!Schema::hasColumn('peminjaman', 'tgl_dikembalikan')) {
                $table->date('tgl_dikembalikan')->nullable()->after('tgl_pengembalian');
            }

            if (!Schema::hasColumn('peminjaman', 'denda_per_hari')) {
                $table->integer('denda_per_hari')->default(30000)->after('catatan_admin');
            }

            if (!Schema::hasColumn('peminjaman', 'telat_hari')) {
                $table->integer('telat_hari')->default(0)->after('denda_per_hari');
            }

            if (!Schema::hasColumn('peminjaman', 'denda_total')) {
                $table->integer('denda_total')->default(0)->after('telat_hari');
            }

            if (!Schema::hasColumn('peminjaman', 'status_denda')) {
                $table->enum('status_denda', ['belum', 'lunas', 'dibebaskan'])
                    ->default('lunas')
                    ->after('denda_total');
            }
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            foreach (['tgl_dikembalikan', 'denda_per_hari', 'telat_hari', 'denda_total', 'status_denda'] as $column) {
                if (Schema::hasColumn('peminjaman', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('buku', 'id') && !Schema::hasColumn('buku', 'id_buku')) {
            DB::statement('ALTER TABLE buku CHANGE id id_buku BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
        }

        Schema::table('buku', function (Blueprint $table) {
            if (!Schema::hasColumn('buku', 'penerbit')) {
                $table->string('penerbit')->nullable()->after('penulis');
            }

            if (!Schema::hasColumn('buku', 'tahun_terbit')) {
                $table->year('tahun_terbit')->nullable()->after('penerbit');
            }

            if (!Schema::hasColumn('buku', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('tahun_terbit');
            }

            if (!Schema::hasColumn('buku', 'cover')) {
                $table->string('cover')->nullable()->after('deskripsi');
            }

            if (!Schema::hasColumn('buku', 'stok')) {
                $table->integer('stok')->default(10)->after('cover');
            }

        });
    }

    public function down(): void
    {
        if (!Schema::hasColumn('buku', 'stok')) {
            return;
        }

        Schema::table('buku', function (Blueprint $table) {
            $table->dropColumn('stok');

        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('ratings', 'status')) {
            Schema::table('ratings', function (Blueprint $table) {
                $table->string('status', 20)->default('menunggu')->after('review');
                $table->foreignId('approved_by')->nullable()->after('status')->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable()->after('approved_by');
            });
        }

        DB::table('ratings')
            ->whereNull('status')
            ->orWhere('status', '')
            ->update(['status' => 'menunggu']);
    }

    public function down(): void
    {
        Schema::table('ratings', function (Blueprint $table) {
            foreach (['approved_at', 'approved_by', 'status'] as $column) {
                if (Schema::hasColumn('ratings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

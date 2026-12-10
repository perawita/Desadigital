<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('penduduks') && !Schema::hasColumn('penduduks', 'deleted_at')) {
            Schema::table('penduduks', function (Blueprint $table) {
                $table->softDeletes();
            });
        }

        if (Schema::hasTable('pengajuan_surats') && !Schema::hasColumn('pengajuan_surats', 'deleted_at')) {
            Schema::table('pengajuan_surats', function (Blueprint $table) {
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('penduduks') && Schema::hasColumn('penduduks', 'deleted_at')) {
            Schema::table('penduduks', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }

        if (Schema::hasTable('pengajuan_surats') && Schema::hasColumn('pengajuan_surats', 'deleted_at')) {
            Schema::table('pengajuan_surats', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('portal_settings') && !Schema::hasColumn('portal_settings', 'sambutan_foto_original')) {
            Schema::table('portal_settings', function (Blueprint $table) {
                $table->string('sambutan_foto_original')->nullable()->after('sambutan_foto');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('portal_settings') && Schema::hasColumn('portal_settings', 'sambutan_foto_original')) {
            Schema::table('portal_settings', function (Blueprint $table) {
                $table->dropColumn('sambutan_foto_original');
            });
        }
    }
};

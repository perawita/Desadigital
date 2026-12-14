<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('portal_settings') && !Schema::hasColumn('portal_settings', 'logo_desa_original')) {
            Schema::table('portal_settings', function (Blueprint $table) {
                $table->string('logo_desa_original')->nullable()->after('logo_desa');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('portal_settings') && Schema::hasColumn('portal_settings', 'logo_desa_original')) {
            Schema::table('portal_settings', function (Blueprint $table) {
                $table->dropColumn('logo_desa_original');
            });
        }
    }
};

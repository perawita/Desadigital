<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portal_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('portal_settings', 'logo_desa')) {
                $table->string('logo_desa', 255)->nullable()->after('nama_desa');
            }
            if (!Schema::hasColumn('portal_settings', 'hero_cta_text')) {
                $table->string('hero_cta_text', 100)->nullable()->after('hero_deskripsi');
            }
            if (!Schema::hasColumn('portal_settings', 'hero_cta_url')) {
                $table->string('hero_cta_url', 255)->nullable()->after('hero_cta_text');
            }
        });
    }

    public function down(): void
    {
        Schema::table('portal_settings', function (Blueprint $table) {
            $cols = array_filter(
                ['logo_desa', 'hero_cta_text', 'hero_cta_url'],
                fn (string $col) => Schema::hasColumn('portal_settings', $col)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};

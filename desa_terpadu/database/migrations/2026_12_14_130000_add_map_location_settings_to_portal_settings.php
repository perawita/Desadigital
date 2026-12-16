<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('portal_settings')) {
            Schema::table('portal_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('portal_settings', 'lokasi_latitude')) {
                    $table->decimal('lokasi_latitude', 10, 7)->nullable()->after('geografis_luas');
                }
                if (!Schema::hasColumn('portal_settings', 'lokasi_longitude')) {
                    $table->decimal('lokasi_longitude', 10, 7)->nullable()->after('lokasi_latitude');
                }
                if (!Schema::hasColumn('portal_settings', 'lokasi_nama')) {
                    $table->string('lokasi_nama', 180)->nullable()->after('lokasi_longitude');
                }
                if (!Schema::hasColumn('portal_settings', 'lokasi_alamat')) {
                    $table->string('lokasi_alamat', 500)->nullable()->after('lokasi_nama');
                }
                if (!Schema::hasColumn('portal_settings', 'peta_animasi_aktif')) {
                    $table->boolean('peta_animasi_aktif')->default(true)->after('lokasi_alamat');
                }
                if (!Schema::hasColumn('portal_settings', 'peta_animasi_kecepatan')) {
                    $table->string('peta_animasi_kecepatan', 20)->default('normal')->after('peta_animasi_aktif');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('portal_settings')) {
            Schema::table('portal_settings', function (Blueprint $table) {
                foreach ([
                    'peta_animasi_kecepatan',
                    'peta_animasi_aktif',
                    'lokasi_alamat',
                    'lokasi_nama',
                    'lokasi_longitude',
                    'lokasi_latitude',
                ] as $col) {
                    if (Schema::hasColumn('portal_settings', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};

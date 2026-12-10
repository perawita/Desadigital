<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portal_settings', function (Blueprint $table) {
            // Geografis Desa
            $table->boolean('geografis_aktif')->default(true)->after('tentang_gambar');
            $table->string('geografis_judul', 255)->default('Geografis Desa')->after('geografis_aktif');
            $table->text('geografis_konten')->nullable()->after('geografis_judul');
            $table->string('geografis_luas', 100)->nullable()->after('geografis_konten');
            $table->string('geografis_batas_utara', 150)->nullable()->after('geografis_luas');
            $table->string('geografis_batas_selatan', 150)->nullable()->after('geografis_batas_utara');
            $table->string('geografis_batas_timur', 150)->nullable()->after('geografis_batas_selatan');
            $table->string('geografis_batas_barat', 150)->nullable()->after('geografis_batas_timur');

            // Visi & Misi Desa
            $table->boolean('visi_misi_aktif')->default(true)->after('geografis_batas_barat');
            $table->text('visi')->nullable()->after('visi_misi_aktif');
            $table->text('misi')->nullable()->after('visi');

            // Potensi Desa
            $table->boolean('potensi_aktif')->default(true)->after('misi');
            $table->string('potensi_judul', 255)->default('Potensi Desa')->after('potensi_aktif');
            $table->text('potensi_konten')->nullable()->after('potensi_judul');

            // Perekonomian Desa
            $table->boolean('perekonomian_aktif')->default(true)->after('potensi_konten');
            $table->string('perekonomian_judul', 255)->default('Perekonomian Desa')->after('perekonomian_aktif');
            $table->text('perekonomian_konten')->nullable()->after('perekonomian_judul');
        });
    }

    public function down(): void
    {
        Schema::table('portal_settings', function (Blueprint $table) {
            $table->dropColumn([
                'geografis_aktif',
                'geografis_judul',
                'geografis_konten',
                'geografis_luas',
                'geografis_batas_utara',
                'geografis_batas_selatan',
                'geografis_batas_timur',
                'geografis_batas_barat',
                'visi_misi_aktif',
                'visi',
                'misi',
                'potensi_aktif',
                'potensi_judul',
                'potensi_konten',
                'perekonomian_aktif',
                'perekonomian_judul',
                'perekonomian_konten',
            ]);
        });
    }
};

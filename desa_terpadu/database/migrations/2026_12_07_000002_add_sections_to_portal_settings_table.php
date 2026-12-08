<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portal_settings', function (Blueprint $table) {
            // Seksi Tentang Desa
            $table->boolean('tentang_aktif')->default(true)->after('hero_deskripsi');
            $table->string('tentang_label', 60)->default('Profil Desa')->after('tentang_aktif');
            $table->string('tentang_judul', 255)->default('Tentang Desa')->after('tentang_label');
            $table->text('tentang_konten_kiri')->nullable()->after('tentang_judul');
            $table->text('tentang_konten_kanan')->nullable()->after('tentang_konten_kiri');
            $table->string('tentang_gambar', 255)->nullable()->after('tentang_konten_kanan');

            // Seksi Struktur Organisasi Pemerintah Desa
            $table->boolean('struktur_aktif')->default(true)->after('tentang_gambar');
            $table->string('struktur_label', 60)->default('Tata Kelola Pemerintahan')->after('struktur_aktif');
            $table->string('struktur_judul', 255)->default('Struktur Organisasi Pemerintah Desa')->after('struktur_label');
            $table->text('struktur_subjudul')->nullable()->after('struktur_judul');

            // Seksi Cara Pengajuan Surat
            $table->boolean('cara_aktif')->default(true)->after('layanan_subjudul');
            $table->string('cara_judul', 255)->default('Cara Pengajuan Surat')->after('cara_aktif');
            $table->json('cara_langkah')->nullable()->after('cara_judul');
        });
    }

    public function down(): void
    {
        Schema::table('portal_settings', function (Blueprint $table) {
            $table->dropColumn([
                'tentang_aktif',
                'tentang_label',
                'tentang_judul',
                'tentang_konten_kiri',
                'tentang_konten_kanan',
                'tentang_gambar',
                'struktur_aktif',
                'struktur_label',
                'struktur_judul',
                'struktur_subjudul',
                'cara_aktif',
                'cara_judul',
                'cara_langkah',
            ]);
        });
    }
};

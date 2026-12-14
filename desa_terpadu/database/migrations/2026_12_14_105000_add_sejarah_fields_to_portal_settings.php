<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portal_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('portal_settings', 'sejarah_aktif')) {
                $table->boolean('sejarah_aktif')->default(true)->after('tentang_gambar');
            }
            if (!Schema::hasColumn('portal_settings', 'sejarah_judul')) {
                $table->string('sejarah_judul', 255)->nullable()->after('sejarah_aktif');
            }
            if (!Schema::hasColumn('portal_settings', 'sejarah_konten')) {
                $table->text('sejarah_konten')->nullable()->after('sejarah_judul');
            }
            if (!Schema::hasColumn('portal_settings', 'sejarah_fase')) {
                $table->json('sejarah_fase')->nullable()->after('sejarah_konten');
            }
        });
    }

    public function down(): void
    {
        Schema::table('portal_settings', function (Blueprint $table) {
            $cols = array_filter(
                ['sejarah_aktif', 'sejarah_judul', 'sejarah_konten', 'sejarah_fase'],
                fn (string $col) => Schema::hasColumn('portal_settings', $col)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};

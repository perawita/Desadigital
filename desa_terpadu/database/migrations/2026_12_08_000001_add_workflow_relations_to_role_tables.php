<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('disposisi_pimpinans', function (Blueprint $table) {
            $table->unsignedBigInteger('parent_disposisi_id')->nullable()->after('id_disposisi')->index();
            $table->unsignedBigInteger('id_pengajuan_surat')->nullable()->after('tujuan_perangkat_id')->index();
        });

        Schema::table('catatan_perangkats', function (Blueprint $table) {
            $table->unsignedBigInteger('id_disposisi')->nullable()->after('id_perangkat')->index();
        });
    }

    public function down(): void
    {
        Schema::table('catatan_perangkats', function (Blueprint $table) {
            $table->dropColumn('id_disposisi');
        });

        Schema::table('disposisi_pimpinans', function (Blueprint $table) {
            $table->dropColumn(['parent_disposisi_id', 'id_pengajuan_surat']);
        });
    }
};

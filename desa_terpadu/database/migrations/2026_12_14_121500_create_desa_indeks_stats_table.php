<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('desa_indeks_stats')) {
            Schema::create('desa_indeks_stats', function (Blueprint $table) {
                $table->id();
                $table->unsignedSmallInteger('tahun')->unique();

                // Stunting (Agregat Publik)
                $table->unsignedInteger('stunting_balita')->default(0);
                $table->unsignedInteger('stunting_kasus')->default(0);
                $table->unsignedTinyInteger('stunting_cakupan_gizi')->default(0);

                // Bansos (Agregat Publik — data individu tidak dibuka di portal)
                $table->unsignedInteger('bansos_blt_dd')->default(0);
                $table->unsignedInteger('bansos_pkh_bpnt')->default(0);
                $table->unsignedTinyInteger('bansos_tersalur')->default(0);

                // Indeks Desa Membangun (IDM)
                $table->decimal('idm_skor', 5, 4)->default(0);
                $table->string('idm_status', 60)->default('Desa Mandiri');
                $table->decimal('idm_iks', 4, 2)->default(0);
                $table->decimal('idm_ike', 4, 2)->default(0);
                $table->decimal('idm_ikl', 4, 2)->default(0);

                // SDGs Desa
                $table->decimal('sdgs_skor', 5, 2)->default(0);
                $table->unsignedTinyInteger('sdgs_target_tercapai')->default(0);
                $table->unsignedTinyInteger('sdgs_total_target')->default(18);
                $table->string('sdgs_prioritas', 150)->nullable();

                $table->unsignedBigInteger('updated_by_user_id')->nullable();
                $table->timestamps();

                $table->foreign('updated_by_user_id')->references('id_user')->on('users')->nullOnDelete();
            });
        }

        // Seed data awal untuk tahun berjalan agar /transparansi langsung hidup dari DB
        $tahun = (int) date('Y');
        if (!DB::table('desa_indeks_stats')->where('tahun', $tahun)->exists()) {
            DB::table('desa_indeks_stats')->insert([
                'tahun'                 => $tahun,
                'stunting_balita'       => 142,
                'stunting_kasus'        => 4,
                'stunting_cakupan_gizi' => 98,
                'bansos_blt_dd'         => 42,
                'bansos_pkh_bpnt'       => 86,
                'bansos_tersalur'       => 94,
                'idm_skor'              => 0.8420,
                'idm_status'            => 'Desa Mandiri',
                'idm_iks'               => 0.89,
                'idm_ike'               => 0.82,
                'idm_ikl'               => 0.81,
                'sdgs_skor'             => 78.40,
                'sdgs_target_tercapai'  => 15,
                'sdgs_total_target'     => 18,
                'sdgs_prioritas'        => 'Desa Layak Air & Ekonomi Merata',
                'created_at'            => now(),
                'updated_at'            => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('desa_indeks_stats');
    }
};

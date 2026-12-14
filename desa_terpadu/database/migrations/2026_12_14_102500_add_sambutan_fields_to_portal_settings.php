<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portal_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('portal_settings', 'sambutan_aktif')) {
                $table->boolean('sambutan_aktif')->default(true)->after('hero_deskripsi');
            }
            if (!Schema::hasColumn('portal_settings', 'sambutan_judul')) {
                $table->string('sambutan_judul', 255)->nullable()->after('sambutan_aktif');
            }
            if (!Schema::hasColumn('portal_settings', 'sambutan_kutipan')) {
                $table->text('sambutan_kutipan')->nullable()->after('sambutan_judul');
            }
            if (!Schema::hasColumn('portal_settings', 'sambutan_isi')) {
                $table->text('sambutan_isi')->nullable()->after('sambutan_kutipan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('portal_settings', function (Blueprint $table) {
            $cols = array_filter(
                ['sambutan_aktif', 'sambutan_judul', 'sambutan_kutipan', 'sambutan_isi'],
                fn ($c) => Schema::hasColumn('portal_settings', $c)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};

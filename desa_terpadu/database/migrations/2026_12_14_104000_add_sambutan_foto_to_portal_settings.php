<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portal_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('portal_settings', 'sambutan_foto')) {
                $table->string('sambutan_foto', 255)->nullable()->after('sambutan_isi');
            }
        });
    }

    public function down(): void
    {
        Schema::table('portal_settings', function (Blueprint $table) {
            if (Schema::hasColumn('portal_settings', 'sambutan_foto')) {
                $table->dropColumn('sambutan_foto');
            }
        });
    }
};

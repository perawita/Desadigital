<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portal_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('portal_settings', 'hero_images')) {
                $table->json('hero_images')->nullable()->after('hero_deskripsi');
            }
        });
    }

    public function down(): void
    {
        Schema::table('portal_settings', function (Blueprint $table) {
            if (Schema::hasColumn('portal_settings', 'hero_images')) {
                $table->dropColumn('hero_images');
            }
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('umkms', 'is_unggulan')) {
            Schema::table('umkms', function (Blueprint $table) {
                $table->boolean('is_unggulan')->default(true)->after('is_published');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('umkms', 'is_unggulan')) {
            Schema::table('umkms', function (Blueprint $table) {
                $table->dropColumn('is_unggulan');
            });
        }
    }
};

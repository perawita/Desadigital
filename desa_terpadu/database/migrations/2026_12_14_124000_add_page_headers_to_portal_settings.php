<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('portal_settings') && !Schema::hasColumn('portal_settings', 'page_headers')) {
            Schema::table('portal_settings', function (Blueprint $table) {
                $table->json('page_headers')->nullable()->after('footer_copyright');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('portal_settings') && Schema::hasColumn('portal_settings', 'page_headers')) {
            Schema::table('portal_settings', function (Blueprint $table) {
                $table->dropColumn('page_headers');
            });
        }
    }
};

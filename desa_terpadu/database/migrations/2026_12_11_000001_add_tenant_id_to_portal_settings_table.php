<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('portal_settings') && !Schema::hasColumn('portal_settings', 'tenant_id')) {
            Schema::table('portal_settings', function (Blueprint $table) {
                $table->unsignedBigInteger('tenant_id')->nullable()->after('id_portal_setting')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('portal_settings') && Schema::hasColumn('portal_settings', 'tenant_id')) {
            Schema::table('portal_settings', function (Blueprint $table) {
                $table->dropIndex(['tenant_id']);
                $table->dropColumn('tenant_id');
            });
        }
    }
};

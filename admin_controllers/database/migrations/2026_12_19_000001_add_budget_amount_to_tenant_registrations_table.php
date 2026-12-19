<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'control';

    public function up(): void
    {
        if (Schema::connection('control')->hasTable('tenant_registrations')
            && !Schema::connection('control')->hasColumn('tenant_registrations', 'budget_amount')) {
            Schema::connection('control')->table('tenant_registrations', function (Blueprint $table) {
                $table->unsignedBigInteger('budget_amount')->nullable()->after('plan_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::connection('control')->hasTable('tenant_registrations')
            && Schema::connection('control')->hasColumn('tenant_registrations', 'budget_amount')) {
            Schema::connection('control')->table('tenant_registrations', function (Blueprint $table) {
                $table->dropColumn('budget_amount');
            });
        }
    }
};

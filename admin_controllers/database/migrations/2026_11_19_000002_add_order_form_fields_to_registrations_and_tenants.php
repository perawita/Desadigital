<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'control';

    public function up(): void
    {
        Schema::connection($this->connection)->table('tenant_registrations', function (Blueprint $table) {
            if (!Schema::connection($this->connection)->hasColumn('tenant_registrations', 'requested_subdomain')) {
                $table->string('requested_subdomain')->nullable()->after('village_name');
            }
            if (!Schema::connection($this->connection)->hasColumn('tenant_registrations', 'address')) {
                $table->text('address')->nullable()->after('province');
            }
            if (!Schema::connection($this->connection)->hasColumn('tenant_registrations', 'kades_name')) {
                $table->string('kades_name')->nullable()->after('address');
            }
            if (!Schema::connection($this->connection)->hasColumn('tenant_registrations', 'duration_months')) {
                $table->integer('duration_months')->default(12)->after('plan_id');
            }
        });

        Schema::connection($this->connection)->table('tenants', function (Blueprint $table) {
            if (!Schema::connection($this->connection)->hasColumn('tenants', 'kades_name')) {
                $table->string('kades_name')->nullable()->after('name');
            }
            if (!Schema::connection($this->connection)->hasColumn('tenants', 'district')) {
                $table->string('district')->nullable()->after('address');
            }
            if (!Schema::connection($this->connection)->hasColumn('tenants', 'regency')) {
                $table->string('regency')->nullable()->after('district');
            }
            if (!Schema::connection($this->connection)->hasColumn('tenants', 'province')) {
                $table->string('province')->nullable()->after('regency');
            }
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->table('tenants', function (Blueprint $table) {
            $table->dropColumn(['kades_name', 'district', 'regency', 'province']);
        });

        Schema::connection($this->connection)->table('tenant_registrations', function (Blueprint $table) {
            $table->dropColumn(['requested_subdomain', 'address', 'kades_name', 'duration_months']);
        });
    }
};

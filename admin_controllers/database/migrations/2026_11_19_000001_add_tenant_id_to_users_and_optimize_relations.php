<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'control';

    public function up(): void
    {
        Schema::connection($this->connection)->table('users', function (Blueprint $table) {
            if (!Schema::connection($this->connection)->hasColumn('users', 'tenant_id')) {
                $table->foreignId('tenant_id')->nullable()->after('id')->constrained('tenants')->nullOnDelete();
            }
            if (!Schema::connection($this->connection)->hasColumn('users', 'role')) {
                $table->string('role')->default('village_admin')->after('email');
            }
        });

        Schema::connection($this->connection)->table('subscriptions', function (Blueprint $table) {
            // Index safely
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->table('subscriptions', function (Blueprint $table) {
            $table->dropIndex(['tenant_id', 'status']);
        });

        Schema::connection($this->connection)->table('users', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropIndex(['tenant_id']);
            $table->dropColumn(['tenant_id', 'role']);
        });
    }
};

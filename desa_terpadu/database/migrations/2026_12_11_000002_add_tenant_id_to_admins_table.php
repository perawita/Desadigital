<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mysql_admin';

    public function up(): void
    {
        $schema = Schema::connection($this->connection);
        if ($schema->hasTable('admins') && !$schema->hasColumn('admins', 'tenant_id')) {
            $schema->table('admins', function (Blueprint $table) {
                $table->unsignedBigInteger('tenant_id')->nullable()->after('id_admin')->index();
            });
        }
    }

    public function down(): void
    {
        $schema = Schema::connection($this->connection);
        if ($schema->hasTable('admins') && $schema->hasColumn('admins', 'tenant_id')) {
            $schema->table('admins', function (Blueprint $table) {
                $table->dropIndex(['tenant_id']);
                $table->dropColumn('tenant_id');
            });
        }
    }
};

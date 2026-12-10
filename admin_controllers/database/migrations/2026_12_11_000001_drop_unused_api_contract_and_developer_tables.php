<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'control';

    public function up(): void
    {
        $schema = Schema::connection($this->connection);

        $schema->disableForeignKeyConstraints();
        foreach ([
            'module_reviews',
            'module_submissions',
            'module_developments',
            'api_endpoint_permissions',
            'api_schemas',
            'api_endpoint_parameters',
            'api_endpoints',
            'api_contract_versions',
            'api_contracts',
        ] as $table) {
            $schema->dropIfExists($table);
        }
        $schema->enableForeignKeyConstraints();
    }

    public function down(): void
    {
        // Tabel-tabel ini sengaja dinonaktifkan dari arsitektur admin_controllers.
    }
};

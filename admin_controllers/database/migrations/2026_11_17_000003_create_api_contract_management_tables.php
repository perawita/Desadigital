<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'control';

    public function up(): void
    {
        // 1. api_contracts
        Schema::connection($this->connection)->create('api_contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('base_path'); // e.g. /api/v1/residents
            $table->enum('status', ['draft', 'published', 'deprecated'])->default('draft');
            $table->timestamps();
        });

        // 2. api_contract_versions
        Schema::connection($this->connection)->create('api_contract_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('api_contract_id')->constrained('api_contracts')->cascadeOnDelete();
            $table->string('version'); // e.g. v1, v2
            $table->enum('status', ['draft', 'active', 'deprecated'])->default('draft');
            $table->text('changelog')->nullable();
            $table->timestamps();

            $table->unique(['api_contract_id', 'version']);
        });

        // 3. api_endpoints
        Schema::connection($this->connection)->create('api_endpoints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('api_contract_version_id')->constrained('api_contract_versions')->cascadeOnDelete();
            $table->enum('method', ['GET', 'POST', 'PUT', 'DELETE', 'PATCH', 'OPTIONS', 'HEAD']);
            $table->string('endpoint'); // e.g. /api/v1/residents/{id}
            $table->string('name');
            $table->string('summary')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_deprecated')->default(false);
            $table->timestamps();
        });

        // 4. api_endpoint_parameters
        Schema::connection($this->connection)->create('api_endpoint_parameters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('api_endpoint_id')->constrained('api_endpoints')->cascadeOnDelete();
            $table->string('name');
            $table->enum('in', ['path', 'query', 'header', 'body']);
            $table->string('type')->default('string');
            $table->boolean('is_required')->default(false);
            $table->text('default_value')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 5. api_schemas
        Schema::connection($this->connection)->create('api_schemas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('api_endpoint_id')->constrained('api_endpoints')->cascadeOnDelete();
            $table->string('type'); // request_body, response_200, response_400, response_422
            $table->string('content_type')->default('application/json');
            $table->json('schema_definition');
            $table->json('example')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 6. api_endpoint_permissions
        Schema::connection($this->connection)->create('api_endpoint_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('api_endpoint_id')->constrained('api_endpoints')->cascadeOnDelete();
            $table->string('permission_code'); // e.g. resident_view, resident_create
            $table->text('description')->nullable();
            $table->boolean('is_required')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('api_endpoint_permissions');
        Schema::connection($this->connection)->dropIfExists('api_schemas');
        Schema::connection($this->connection)->dropIfExists('api_endpoint_parameters');
        Schema::connection($this->connection)->dropIfExists('api_endpoints');
        Schema::connection($this->connection)->dropIfExists('api_contract_versions');
        Schema::connection($this->connection)->dropIfExists('api_contracts');
    }
};

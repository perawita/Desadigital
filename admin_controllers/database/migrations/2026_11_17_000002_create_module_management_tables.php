<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'control';

    public function up(): void
    {
        // 1. module_categories
        Schema::connection($this->connection)->create('module_categories', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. modules
        Schema::connection($this->connection)->create('modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('module_categories')->nullOnDelete();
            $table->string('code')->unique()->index(); // e.g. resident_management
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->enum('status', ['draft', 'development', 'review', 'published', 'archived'])->default('draft');
            $table->boolean('is_core')->default(false);
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        // 3. module_versions
        Schema::connection($this->connection)->create('module_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->string('version'); // e.g. 1.0.0
            $table->text('changelog')->nullable();
            $table->string('min_core_version')->nullable();
            $table->enum('status', ['draft', 'beta', 'rc', 'stable', 'deprecated'])->default('draft');
            $table->timestamps();

            $table->unique(['module_id', 'version']);
        });

        // 4. module_releases
        Schema::connection($this->connection)->create('module_releases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_version_id')->constrained('module_versions')->cascadeOnDelete();
            $table->string('release_tag');
            $table->text('release_notes')->nullable();
            $table->string('checksum')->nullable();
            $table->string('download_url')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->foreignId('released_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // 5. module_dependencies
        Schema::connection($this->connection)->create('module_dependencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->foreignId('depends_on_module_id')->constrained('modules')->cascadeOnDelete();
            $table->string('min_version')->nullable();
            $table->string('max_version')->nullable();
            $table->boolean('is_required')->default(true);
            $table->timestamps();

            $table->unique(['module_id', 'depends_on_module_id']);
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('module_dependencies');
        Schema::connection($this->connection)->dropIfExists('module_releases');
        Schema::connection($this->connection)->dropIfExists('module_versions');
        Schema::connection($this->connection)->dropIfExists('modules');
        Schema::connection($this->connection)->dropIfExists('module_categories');
    }
};

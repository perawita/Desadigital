<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'control';

    public function up(): void
    {
        // 1. features
        Schema::connection($this->connection)->create('features', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->index(); // e.g. resident_view, resident_create, max_residents
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('type', ['boolean', 'quota', 'tier'])->default('boolean');
            $table->string('default_value')->nullable();
            $table->timestamps();
        });

        // 2. module_features
        Schema::connection($this->connection)->create('module_features', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->foreignId('feature_id')->constrained('features')->cascadeOnDelete();
            $table->boolean('is_default')->default(true);
            $table->timestamps();

            $table->unique(['module_id', 'feature_id']);
        });

        // 3. feature_limits
        Schema::connection($this->connection)->create('feature_limits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('feature_id')->constrained('features')->cascadeOnDelete();
            $table->enum('limit_type', ['daily', 'monthly', 'yearly', 'total'])->default('monthly');
            $table->unsignedBigInteger('default_limit')->nullable(); // null means unlimited
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('feature_limits');
        Schema::connection($this->connection)->dropIfExists('module_features');
        Schema::connection($this->connection)->dropIfExists('features');
    }
};

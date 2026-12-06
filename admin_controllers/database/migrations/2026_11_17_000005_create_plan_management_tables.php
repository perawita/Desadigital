<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'control';

    public function up(): void
    {
        // 1. plans
        Schema::connection($this->connection)->create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // basic, premium, pro, enterprise
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_popular')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 2. plan_prices
        Schema::connection($this->connection)->create('plan_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_id')->constrained('plans')->cascadeOnDelete();
            $table->enum('billing_cycle', ['monthly', 'yearly', 'lifetime'])->default('monthly');
            $table->decimal('price', 14, 2)->default(0);
            $table->string('currency', 3)->default('IDR');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 3. plan_modules
        Schema::connection($this->connection)->create('plan_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_id')->constrained('plans')->cascadeOnDelete();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->boolean('is_included')->default(true);
            $table->timestamps();

            $table->unique(['plan_id', 'module_id']);
        });

        // 4. plan_features
        Schema::connection($this->connection)->create('plan_features', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_id')->constrained('plans')->cascadeOnDelete();
            $table->foreignId('feature_id')->constrained('features')->cascadeOnDelete();
            $table->boolean('is_enabled')->default(true);
            $table->unsignedBigInteger('limit_value')->nullable(); // null for unlimited / boolean true
            $table->timestamps();

            $table->unique(['plan_id', 'feature_id']);
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('plan_features');
        Schema::connection($this->connection)->dropIfExists('plan_modules');
        Schema::connection($this->connection)->dropIfExists('plan_prices');
        Schema::connection($this->connection)->dropIfExists('plans');
    }
};

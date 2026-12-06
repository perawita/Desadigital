<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'control';

    public function up(): void
    {
        // 1. subscriptions
        Schema::connection($this->connection)->create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('plan_id')->constrained('plans')->cascadeOnDelete();
            $table->enum('status', ['trial', 'active', 'past_due', 'cancelled', 'expired'])->default('active');
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
        });

        // 2. tenant_modules
        Schema::connection($this->connection)->create('tenant_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->timestamp('activated_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'module_id']);
        });

        // 3. tenant_features
        Schema::connection($this->connection)->create('tenant_features', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('feature_id')->constrained('features')->cascadeOnDelete();
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();

            $table->unique(['tenant_id', 'feature_id']);
        });

        // 4. tenant_feature_entitlements
        Schema::connection($this->connection)->create('tenant_feature_entitlements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('feature_id')->constrained('features')->cascadeOnDelete();
            $table->enum('limit_type', ['boolean', 'quota'])->default('boolean');
            $table->unsignedBigInteger('quota_limit')->nullable(); // null for unlimited
            $table->unsignedBigInteger('quota_used')->default(0);
            $table->enum('reset_period', ['never', 'daily', 'monthly', 'yearly'])->default('never');
            $table->timestamp('last_reset_at')->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'feature_id']);
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('tenant_feature_entitlements');
        Schema::connection($this->connection)->dropIfExists('tenant_features');
        Schema::connection($this->connection)->dropIfExists('tenant_modules');
        Schema::connection($this->connection)->dropIfExists('subscriptions');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::connection('control')->hasTable('tenant_sessions')) {
            return;
        }

        Schema::connection('control')->create('tenant_sessions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->index();
            $table->unsignedBigInteger('control_user_id')->nullable()->index();
            $table->string('session_id', 128)->index();
            $table->string('guard_name', 32)->default('web');
            $table->unsignedBigInteger('local_user_id')->nullable();
            $table->string('user_name');
            $table->string('user_email')->nullable()->index();
            $table->string('user_role', 48)->default('user');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('last_active_at')->nullable()->index();
            $table->timestamp('revoked_at')->nullable()->index();
            $table->timestamps();

            $table->unique(['session_id', 'guard_name'], 'tenant_sessions_sid_guard_unique');
        });
    }

    public function down(): void
    {
        Schema::connection('control')->dropIfExists('tenant_sessions');
    }
};

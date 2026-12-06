<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'control';

    public function up(): void
    {
        Schema::connection($this->connection)->table('plans', function (Blueprint $table) {
            if (!Schema::connection($this->connection)->hasColumn('plans', 'order')) {
                $table->integer('order')->default(1)->after('sort_order');
            }
        });

        Schema::connection($this->connection)->table('plan_modules', function (Blueprint $table) {
            if (!Schema::connection($this->connection)->hasColumn('plan_modules', 'module_code')) {
                $table->string('module_code')->nullable()->after('module_id');
            }
        });

        Schema::connection($this->connection)->table('plan_features', function (Blueprint $table) {
            if (!Schema::connection($this->connection)->hasColumn('plan_features', 'feature_code')) {
                $table->string('feature_code')->nullable()->after('feature_id');
            }
            if (!Schema::connection($this->connection)->hasColumn('plan_features', 'quota_unit')) {
                $table->string('quota_unit')->nullable()->after('limit_value');
            }
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->table('plan_features', function (Blueprint $table) {
            $table->dropColumn(['quota_unit', 'feature_code']);
        });

        Schema::connection($this->connection)->table('plan_modules', function (Blueprint $table) {
            $table->dropColumn(['module_code']);
        });

        Schema::connection($this->connection)->table('plans', function (Blueprint $table) {
            $table->dropColumn(['order']);
        });
    }
};

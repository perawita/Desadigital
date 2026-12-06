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
            $table->string('tier_tag')->nullable()->after('name'); // e.g. "Paling Populer", "Starter"
            $table->boolean('is_custom_price')->default(false)->after('is_popular');
            $table->string('custom_cta_text')->nullable()->after('is_custom_price'); // e.g. "Hubungi Sales"
        });

        Schema::connection($this->connection)->table('plan_prices', function (Blueprint $table) {
            $table->integer('duration_months')->default(1)->after('billing_cycle'); // 1, 3, 6, 12
            $table->decimal('original_price', 15, 2)->default(0)->after('price');
            $table->decimal('discount_price', 15, 2)->default(0)->after('original_price');
            $table->integer('discount_percent')->default(0)->after('discount_price');
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->table('plan_prices', function (Blueprint $table) {
            $table->dropColumn(['duration_months', 'original_price', 'discount_price', 'discount_percent']);
        });

        Schema::connection($this->connection)->table('plans', function (Blueprint $table) {
            $table->dropColumn(['tier_tag', 'is_custom_price', 'custom_cta_text']);
        });
    }
};

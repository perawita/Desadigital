<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'control';

    public function up(): void
    {
        Schema::connection($this->connection)->create('tenant_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('village_name');
            $table->string('village_code')->nullable();
            $table->string('district'); // kecamatan
            $table->string('regency'); // kabupaten
            $table->string('province');
            $table->string('applicant_name');
            $table->string('applicant_position')->default('Kepala Desa');
            $table->string('applicant_email');
            $table->string('applicant_phone');
            $table->string('sk_kades_number')->nullable();
            $table->string('sk_kades_file')->nullable();
            $table->foreignId('plan_id')->nullable()->constrained('plans')->nullOnDelete();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('tenant_registrations');
    }
};

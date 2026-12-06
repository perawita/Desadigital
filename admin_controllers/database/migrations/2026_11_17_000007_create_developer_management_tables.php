<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'control';

    public function up(): void
    {
        // 1. module_developments
        Schema::connection($this->connection)->create('module_developments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->foreignId('developer_id')->constrained('users')->cascadeOnDelete();
            $table->string('branch_name')->nullable();
            $table->string('repository_url')->nullable();
            $table->enum('status', ['planning', 'in_progress', 'completed', 'paused'])->default('planning');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        // 2. module_submissions
        Schema::connection($this->connection)->create('module_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_development_id')->constrained('module_developments')->cascadeOnDelete();
            $table->foreignId('module_version_id')->constrained('module_versions')->cascadeOnDelete();
            $table->foreignId('submitted_by')->constrained('users')->cascadeOnDelete();
            $table->text('submission_notes')->nullable();
            $table->string('commit_hash')->nullable();
            $table->enum('status', ['pending', 'reviewing', 'approved', 'rejected'])->default('pending');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });

        // 3. module_reviews
        Schema::connection($this->connection)->create('module_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_submission_id')->constrained('module_submissions')->cascadeOnDelete();
            $table->foreignId('reviewer_id')->constrained('users')->cascadeOnDelete();
            $table->enum('review_status', ['approved', 'changes_requested', 'rejected'])->default('changes_requested');
            $table->text('feedback')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('module_reviews');
        Schema::connection($this->connection)->dropIfExists('module_submissions');
        Schema::connection($this->connection)->dropIfExists('module_developments');
    }
};

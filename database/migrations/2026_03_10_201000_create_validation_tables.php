<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('validation_workflows', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('validation_steps', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('workflow_id')->constrained('validation_workflows')->cascadeOnDelete();
            $table->unsignedSmallInteger('level');
            $table->string('name');
            $table->string('role_name', 120)->nullable();
            $table->unsignedSmallInteger('min_approvals')->default(1);
            $table->boolean('is_mandatory')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['workflow_id', 'level'], 'validation_steps_workflow_level_unique');
        });

        Schema::create('validation_requests', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('workflow_id')->constrained('validation_workflows')->restrictOnDelete();
            $table->morphs('validatable');
            $table->foreignId('requested_by')->constrained('users')->cascadeOnDelete();
            $table->enum('status', ['draft', 'submitted', 'approved', 'rejected', 'cancelled'])->default('draft')->index();
            $table->unsignedSmallInteger('current_level')->nullable();
            $table->text('justification')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->text('final_comment')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['validatable_type', 'validatable_id'], 'validation_requests_validatable_idx');
        });

        Schema::create('validation_actions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('validation_request_id')->constrained('validation_requests')->cascadeOnDelete();
            $table->foreignId('validation_step_id')->nullable()->constrained('validation_steps')->nullOnDelete();
            $table->foreignId('acted_by')->constrained('users')->cascadeOnDelete();
            $table->enum('action', ['submitted', 'approved', 'rejected', 'requested_changes']);
            $table->text('comment')->nullable();
            $table->timestamp('acted_at');
            $table->timestamps();
            $table->index(['validation_request_id', 'validation_step_id', 'action'], 'validation_actions_step_action_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('validation_actions');
        Schema::dropIfExists('validation_requests');
        Schema::dropIfExists('validation_steps');
        Schema::dropIfExists('validation_workflows');
    }
};

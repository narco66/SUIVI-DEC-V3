<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operational_updates', function (Blueprint $table): void {
            $table->id();
            $table->morphs('trackable');
            $table->foreignId('actor_assignment_id')->nullable()->constrained('actor_assignments')->nullOnDelete();
            $table->foreignId('reported_by')->constrained('users')->cascadeOnDelete();
            $table->date('report_date');
            $table->enum('status', ['not_started', 'in_progress', 'at_risk', 'blocked', 'completed', 'cancelled'])->default('in_progress')->index();
            $table->decimal('progress_rate', 5, 2)->default(0);
            $table->enum('validation_state', ['draft', 'submitted', 'approved', 'rejected'])->default('draft')->index();
            $table->text('achievements')->nullable();
            $table->text('blockers')->nullable();
            $table->text('risks')->nullable();
            $table->text('corrective_actions')->nullable();
            $table->text('next_step')->nullable();
            $table->date('next_due_date')->nullable();
            $table->text('evidence')->nullable();
            $table->foreignId('validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('validated_at')->nullable();
            $table->text('validation_comment')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['trackable_type', 'trackable_id', 'report_date'], 'op_updates_trackable_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operational_updates');
    }
};

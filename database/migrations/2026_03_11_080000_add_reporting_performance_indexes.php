<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('actions', function (Blueprint $table): void {
            $table->index(['axis_id', 'status', 'end_date'], 'actions_axis_status_end_idx');
        });

        Schema::table('activities', function (Blueprint $table): void {
            $table->index(['action_id', 'status', 'end_date'], 'activities_action_status_end_idx');
            $table->index(['direction_id', 'status'], 'activities_direction_status_idx');
        });

        Schema::table('milestones', function (Blueprint $table): void {
            $table->index(['activity_id', 'status', 'expected_date'], 'milestones_activity_status_date_idx');
        });

        Schema::table('deliverables', function (Blueprint $table): void {
            $table->index(['activity_id', 'status', 'expected_date'], 'deliverables_activity_status_date_idx');
        });

        Schema::table('actor_assignments', function (Blueprint $table): void {
            $table->index(['user_id', 'type', 'start_date', 'end_date'], 'assignments_user_type_period_idx');
        });

        Schema::table('operational_updates', function (Blueprint $table): void {
            $table->index(['actor_assignment_id', 'report_date'], 'op_updates_assignment_date_idx');
            $table->index(['status', 'validation_state', 'report_date'], 'op_updates_status_validation_date_idx');
            $table->index(['next_due_date', 'status'], 'op_updates_due_status_idx');
        });
    }

    public function down(): void
    {
        Schema::table('operational_updates', function (Blueprint $table): void {
            $table->dropIndex('op_updates_assignment_date_idx');
            $table->dropIndex('op_updates_status_validation_date_idx');
            $table->dropIndex('op_updates_due_status_idx');
        });

        Schema::table('actor_assignments', function (Blueprint $table): void {
            $table->dropIndex('assignments_user_type_period_idx');
        });

        Schema::table('deliverables', function (Blueprint $table): void {
            $table->dropIndex('deliverables_activity_status_date_idx');
        });

        Schema::table('milestones', function (Blueprint $table): void {
            $table->dropIndex('milestones_activity_status_date_idx');
        });

        Schema::table('activities', function (Blueprint $table): void {
            $table->dropIndex('activities_action_status_end_idx');
            $table->dropIndex('activities_direction_status_idx');
        });

        Schema::table('actions', function (Blueprint $table): void {
            $table->dropIndex('actions_axis_status_end_idx');
        });
    }
};

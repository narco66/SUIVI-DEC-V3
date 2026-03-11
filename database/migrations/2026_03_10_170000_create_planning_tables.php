<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('action_plans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('decision_id')->constrained('decisions')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->enum('status', ['draft', 'active', 'completed', 'cancelled'])->default('draft')->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique('decision_id');
        });

        Schema::create('strategic_axes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('action_plan_id')->constrained('action_plans')->cascadeOnDelete();
            $table->string('title');
            $table->string('code', 50)->unique();
            $table->unsignedInteger('order')->default(1);
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('actions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('axis_id')->constrained('strategic_axes')->cascadeOnDelete();
            $table->string('title');
            $table->string('code', 50)->unique();
            $table->text('description')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->unsignedTinyInteger('priority')->default(3);
            $table->enum('status', ['draft', 'active', 'completed', 'blocked', 'cancelled'])->default('draft')->index();
            $table->decimal('progress_rate', 5, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('activities', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('action_id')->constrained('actions')->cascadeOnDelete();
            $table->string('title');
            $table->string('code', 50)->unique();
            $table->text('description')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('budget', 15, 2)->nullable();
            $table->enum('status', ['draft', 'active', 'completed', 'blocked', 'cancelled'])->default('draft')->index();
            $table->decimal('progress_rate', 5, 2)->default(0);
            $table->foreignId('direction_id')->nullable()->constrained('directions')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('milestones', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('activity_id')->constrained('activities')->cascadeOnDelete();
            $table->string('title');
            $table->date('expected_date')->nullable();
            $table->date('achieved_date')->nullable();
            $table->enum('status', ['pending', 'achieved', 'late', 'cancelled'])->default('pending')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('deliverables', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('activity_id')->constrained('activities')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('expected_date')->nullable();
            $table->enum('status', ['pending', 'submitted', 'validated', 'rejected'])->default('pending')->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliverables');
        Schema::dropIfExists('milestones');
        Schema::dropIfExists('activities');
        Schema::dropIfExists('actions');
        Schema::dropIfExists('strategic_axes');
        Schema::dropIfExists('action_plans');
    }
};

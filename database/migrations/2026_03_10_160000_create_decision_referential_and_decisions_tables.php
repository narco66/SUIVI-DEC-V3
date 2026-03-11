<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('decision_types', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('code', 30)->unique();
            $table->string('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('decision_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('code', 30)->unique();
            $table->string('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('domains', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('code', 30)->unique();
            $table->string('description')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('domains')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('decisions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('session_id')->constrained('sessions')->cascadeOnDelete();
            $table->string('code', 50)->unique();
            $table->string('title', 500);
            $table->text('summary')->nullable();
            $table->longText('description')->nullable();
            $table->string('legal_basis')->nullable();
            $table->foreignId('type_id')->constrained('decision_types');
            $table->foreignId('category_id')->nullable()->constrained('decision_categories')->nullOnDelete();
            $table->unsignedTinyInteger('priority')->default(3);
            $table->foreignId('domain_id')->nullable()->constrained('domains')->nullOnDelete();
            $table->enum('status', ['draft', 'active', 'in_progress', 'validated', 'closed', 'cancelled'])->default('draft')->index();
            $table->date('date_adoption')->nullable();
            $table->date('date_echeance')->nullable();
            $table->foreignId('institution_id')->nullable()->constrained('institutions')->nullOnDelete();
            $table->decimal('progress_rate', 5, 2)->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('decisions');
        Schema::dropIfExists('domains');
        Schema::dropIfExists('decision_categories');
        Schema::dropIfExists('decision_types');
    }
};

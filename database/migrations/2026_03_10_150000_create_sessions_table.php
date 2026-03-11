<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sessions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('organ_id')->constrained()->cascadeOnDelete();
            $table->string('code', 50)->unique();
            $table->string('type', 120);
            $table->string('title');
            $table->date('date_start');
            $table->date('date_end')->nullable();
            $table->string('location')->nullable();
            $table->enum('status', ['draft', 'planned', 'held', 'closed', 'cancelled'])->default('draft')->index();
            $table->text('agenda')->nullable();
            $table->text('notes')->nullable();
            $table->string('minutes_document_path')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
};

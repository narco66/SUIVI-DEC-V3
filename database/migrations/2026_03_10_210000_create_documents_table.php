<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table): void {
            $table->id();
            $table->morphs('documentable');
            $table->string('title');
            $table->string('reference', 120)->nullable();
            $table->enum('classification', ['public', 'internal', 'confidential', 'secret'])->default('internal')->index();
            $table->enum('status', ['draft', 'active', 'archived', 'rejected'])->default('draft')->index();
            $table->unsignedInteger('version')->default(1);
            $table->string('original_name');
            $table->string('storage_path');
            $table->string('mime_type', 120);
            $table->unsignedBigInteger('size_bytes');
            $table->string('checksum_sha256', 64);
            $table->text('description')->nullable();
            $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('validated_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['documentable_type', 'documentable_id', 'status'], 'documents_target_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};

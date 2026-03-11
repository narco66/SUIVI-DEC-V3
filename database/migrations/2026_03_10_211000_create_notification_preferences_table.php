<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_preferences', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->boolean('validation_submitted_database')->default(true);
            $table->boolean('validation_submitted_mail')->default(false);
            $table->boolean('validation_final_database')->default(true);
            $table->boolean('validation_final_mail')->default(false);
            $table->boolean('operational_alert_database')->default(true);
            $table->boolean('operational_alert_mail')->default(false);
            $table->boolean('decision_update_database')->default(true);
            $table->boolean('decision_update_mail')->default(false);
            $table->boolean('system_database')->default(true);
            $table->boolean('system_mail')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_preferences');
    }
};

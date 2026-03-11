<?php

namespace Tests\Unit;

use App\Enums\AuditAction;
use App\Models\User;
use App\Services\Audit\AuditLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLoggerTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_an_audit_log_entry(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        app(AuditLogger::class)->log(
            AuditAction::EXPORTED,
            null,
            null,
            ['type' => 'excel'],
            ['scope' => 'decisions']
        );

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'action' => AuditAction::EXPORTED->value,
        ]);
    }
}

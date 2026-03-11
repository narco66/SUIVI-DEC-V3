<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportingAuditTrailTest extends TestCase
{
    use RefreshDatabase;

    public function test_reporting_export_writes_audit_export_log(): void
    {
        $this->seed(RbacSeeder::class);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $user->assignRole('administrateur-metier');

        $from = now()->subMonth()->format('Y-m-d');
        $to = now()->format('Y-m-d');

        $response = $this->actingAs($user)->get(route('admin.reports.export.decisions-excel', compact('from', 'to')));
        $response->assertOk();

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'action' => 'exported',
        ]);
    }
}

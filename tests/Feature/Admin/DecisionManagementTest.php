<?php

namespace Tests\Feature\Admin;

use App\Models\CommunitySession;
use App\Models\DecisionType;
use App\Models\Organ;
use App\Models\User;
use Database\Seeders\DecisionReferentialSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DecisionManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_without_decision_permission_cannot_access_decisions_admin(): void
    {
        $this->seed(RbacSeeder::class);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $user->assignRole('lecteur-audit');

        $response = $this->actingAs($user)->get(route('admin.decisions.index'));
        $response->assertForbidden();
    }

    public function test_admin_can_create_decision(): void
    {
        $this->seed(RbacSeeder::class);
        $this->seed(DecisionReferentialSeeder::class);

        $admin = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $admin->assignRole('administrateur-metier');

        $organ = Organ::query()->create([
            'name' => 'Organe Test',
            'code' => 'ORG-DEC',
            'level' => 'Strategique',
        ]);

        $session = CommunitySession::query()->create([
            'organ_id' => $organ->id,
            'code' => 'SES-DEC-001',
            'type' => 'Ordinaire',
            'title' => 'Session pour decisions',
            'date_start' => '2026-03-20',
            'status' => 'held',
            'created_by' => $admin->id,
        ]);

        $type = DecisionType::query()->where('code', 'DEC')->firstOrFail();

        $response = $this->actingAs($admin)->post(route('admin.decisions.store'), [
            'session_id' => $session->id,
            'code' => 'DEC-2026-001',
            'title' => 'Decision de test',
            'type_id' => $type->id,
            'priority' => 2,
            'status' => 'active',
            'progress_rate' => 0,
        ]);

        $response->assertRedirect(route('admin.decisions.index'));
        $this->assertDatabaseHas('decisions', [
            'code' => 'DEC-2026-001',
            'session_id' => $session->id,
            'type_id' => $type->id,
            'status' => 'active',
        ]);
    }
}

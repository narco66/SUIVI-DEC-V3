<?php

namespace Tests\Feature\Admin;

use App\Models\CommunitySession;
use App\Models\Organ;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssignmentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_without_assignment_permission_cannot_access_assignments_admin(): void
    {
        $this->seed(RbacSeeder::class);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $user->assignRole('lecteur-audit');

        $response = $this->actingAs($user)->get(route('admin.assignments.index'));
        $response->assertForbidden();
    }

    public function test_admin_can_create_assignment_on_session(): void
    {
        $this->seed(RbacSeeder::class);

        $admin = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $admin->assignRole('administrateur-metier');

        $assignee = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);

        $organ = Organ::query()->create([
            'name' => 'Organe Affectation',
            'code' => 'ORG-AFF',
            'level' => 'Technique',
        ]);

        $session = CommunitySession::query()->create([
            'organ_id' => $organ->id,
            'code' => 'SES-AFF-001',
            'type' => 'Ordinaire',
            'title' => 'Session affectation',
            'date_start' => '2026-03-25',
            'status' => 'planned',
            'created_by' => $admin->id,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.assignments.store'), [
            'entity_type' => 'session',
            'entity_id' => $session->id,
            'user_id' => $assignee->id,
            'type' => 'owner',
            'start_date' => '2026-03-25',
        ]);

        $response->assertRedirect(route('admin.assignments.index'));
        $this->assertDatabaseHas('actor_assignments', [
            'assignable_type' => CommunitySession::class,
            'assignable_id' => $session->id,
            'user_id' => $assignee->id,
            'type' => 'owner',
        ]);
    }
}

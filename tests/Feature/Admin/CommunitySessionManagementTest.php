<?php

namespace Tests\Feature\Admin;

use App\Models\CommunitySession;
use App\Models\Organ;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommunitySessionManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_without_session_permission_cannot_access_sessions_admin(): void
    {
        $this->seed(RbacSeeder::class);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $user->assignRole('commissaire');

        $response = $this->actingAs($user)->get(route('admin.sessions.index'));
        $response->assertForbidden();
    }

    public function test_admin_can_create_community_session(): void
    {
        $this->seed(RbacSeeder::class);

        $admin = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $admin->assignRole('administrateur-metier');

        $organ = Organ::query()->create([
            'name' => 'Conseil Test',
            'code' => 'ORG-TST',
            'level' => 'Technique',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.sessions.store'), [
            'organ_id' => $organ->id,
            'code' => 'SES-2026-001',
            'type' => 'Ordinaire',
            'title' => 'Session ordinaire test',
            'date_start' => '2026-03-15',
            'date_end' => '2026-03-16',
            'location' => 'Libreville',
            'status' => 'planned',
            'agenda' => 'Agenda test',
            'notes' => 'Notes test',
        ]);

        $response->assertRedirect(route('admin.sessions.index'));

        $this->assertDatabaseHas('sessions', [
            'code' => 'SES-2026-001',
            'organ_id' => $organ->id,
            'status' => 'planned',
        ]);

        $session = CommunitySession::query()->where('code', 'SES-2026-001')->firstOrFail();
        $this->assertSame($admin->id, $session->created_by);
    }
}

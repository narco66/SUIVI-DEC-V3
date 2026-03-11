<?php

namespace Tests\Feature\Admin;

use App\Models\ActionPlan;
use App\Models\CommunitySession;
use App\Models\Decision;
use App\Models\DecisionType;
use App\Models\Organ;
use App\Models\StrategicAxis;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlanningManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_without_planning_permission_cannot_access_planning_admin(): void
    {
        $this->seed(RbacSeeder::class);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $user->assignRole('lecteur-audit');

        $response = $this->actingAs($user)->get(route('admin.action-plans.index'));
        $response->assertForbidden();
    }

    public function test_admin_can_create_action_plan_and_axis(): void
    {
        $this->seed(RbacSeeder::class);

        $admin = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $admin->assignRole('administrateur-metier');

        $organ = Organ::query()->create([
            'name' => 'Organe Plan',
            'code' => 'ORG-PLN',
            'level' => 'Technique',
        ]);

        $session = CommunitySession::query()->create([
            'organ_id' => $organ->id,
            'code' => 'SES-PLN-001',
            'type' => 'Ordinaire',
            'title' => 'Session planification',
            'date_start' => '2026-03-21',
            'status' => 'held',
            'created_by' => $admin->id,
        ]);

        $type = DecisionType::query()->create([
            'name' => 'Decision',
            'code' => 'DEC',
        ]);

        $decision = Decision::query()->create([
            'session_id' => $session->id,
            'code' => 'DEC-PLN-001',
            'title' => 'Decision pour plan',
            'type_id' => $type->id,
            'priority' => 2,
            'status' => 'active',
            'created_by' => $admin->id,
        ]);

        $planResponse = $this->actingAs($admin)->post(route('admin.action-plans.store'), [
            'decision_id' => $decision->id,
            'title' => 'Plan principal',
            'status' => 'active',
        ]);

        $planResponse->assertRedirect(route('admin.action-plans.index'));
        $this->assertDatabaseHas('action_plans', [
            'decision_id' => $decision->id,
            'title' => 'Plan principal',
        ]);

        $plan = ActionPlan::query()->where('decision_id', $decision->id)->firstOrFail();

        $axisResponse = $this->actingAs($admin)->post(route('admin.axes.store'), [
            'action_plan_id' => $plan->id,
            'title' => 'Axe 1',
            'code' => 'AXE-001',
            'order' => 1,
        ]);

        $axisResponse->assertRedirect(route('admin.axes.index'));
        $axis = StrategicAxis::query()->where('code', 'AXE-001')->firstOrFail();
        $this->assertSame($plan->id, $axis->action_plan_id);
    }
}

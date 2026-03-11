<?php

namespace Tests\Feature\Admin;

use App\Models\ActionPlan;
use App\Models\CommunitySession;
use App\Models\Decision;
use App\Models\DecisionCategory;
use App\Models\DecisionType;
use App\Models\Domain;
use App\Models\OperationalUpdate;
use App\Models\Organ;
use App\Models\PlanAction;
use App\Models\StrategicAxis;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperationalUpdateManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_without_operational_permission_cannot_access_operational_updates_admin(): void
    {
        $this->seed(RbacSeeder::class);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $user->assignRole('lecteur-audit');

        $response = $this->actingAs($user)->get(route('admin.operational-updates.index'));
        $response->assertForbidden();
    }

    public function test_admin_can_create_operational_update_on_action(): void
    {
        $this->seed(RbacSeeder::class);

        $admin = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $admin->assignRole('administrateur-metier');

        $action = $this->createActionGraph($admin);

        $response = $this->actingAs($admin)->post(route('admin.operational-updates.store'), [
            'trackable_type' => 'action',
            'trackable_id' => $action->id,
            'report_date' => '2026-04-01',
            'status' => 'in_progress',
            'progress_rate' => 32.5,
            'validation_state' => 'draft',
            'achievements' => 'Collecte des donnees techniques.',
            'blockers' => 'Retard de validation budgetaire.',
            'risks' => 'Risque de depassement delai.',
            'corrective_actions' => 'Escalade au secretariat executif.',
            'next_step' => 'Lancer les consultations nationales.',
            'next_due_date' => '2026-04-20',
            'evidence' => 'PV-RUN-2026-04-01',
        ]);

        $response->assertRedirect(route('admin.operational-updates.index'));
        $this->assertDatabaseHas('operational_updates', [
            'trackable_type' => PlanAction::class,
            'trackable_id' => $action->id,
            'reported_by' => $admin->id,
            'status' => 'in_progress',
            'validation_state' => 'draft',
        ]);
    }

    public function test_admin_can_update_operational_validation_state(): void
    {
        $this->seed(RbacSeeder::class);

        $admin = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $admin->assignRole('administrateur-metier');

        $action = $this->createActionGraph($admin);

        $update = OperationalUpdate::query()->create([
            'trackable_type' => $action->getMorphClass(),
            'trackable_id' => $action->id,
            'reported_by' => $admin->id,
            'report_date' => '2026-04-01',
            'status' => 'in_progress',
            'progress_rate' => 45,
            'validation_state' => 'submitted',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.operational-updates.update', $update), [
            'trackable_type' => 'action',
            'trackable_id' => $action->id,
            'report_date' => '2026-04-02',
            'status' => 'completed',
            'progress_rate' => 100,
            'validation_state' => 'approved',
        ]);

        $response->assertRedirect(route('admin.operational-updates.index'));
        $this->assertDatabaseHas('operational_updates', [
            'id' => $update->id,
            'status' => 'completed',
            'validation_state' => 'approved',
            'validated_by' => $admin->id,
        ]);
    }

    private function createActionGraph(User $admin): PlanAction
    {
        $organ = Organ::query()->create([
            'name' => 'Organe Suivi',
            'code' => 'ORG-SUIVI',
            'level' => 'Technique',
        ]);

        $session = CommunitySession::query()->create([
            'organ_id' => $organ->id,
            'code' => 'SES-SUIVI-001',
            'type' => 'Ordinaire',
            'title' => 'Session de suivi operationnel',
            'date_start' => '2026-03-15',
            'status' => 'planned',
            'created_by' => $admin->id,
        ]);

        $type = DecisionType::query()->create([
            'name' => 'Decision',
            'code' => 'DEC',
        ]);

        $category = DecisionCategory::query()->create([
            'name' => 'Pilotage',
            'code' => 'PIL',
        ]);

        $domain = Domain::query()->create([
            'name' => 'Cooperation',
            'code' => 'COOP',
        ]);

        $decision = Decision::query()->create([
            'session_id' => $session->id,
            'code' => 'DEC-SUIVI-001',
            'title' => 'Decision de suivi operationnel',
            'type_id' => $type->id,
            'category_id' => $category->id,
            'domain_id' => $domain->id,
            'status' => 'active',
            'created_by' => $admin->id,
        ]);

        $plan = ActionPlan::query()->create([
            'decision_id' => $decision->id,
            'title' => 'Plan de mise en oeuvre',
            'status' => 'active',
        ]);

        $axis = StrategicAxis::query()->create([
            'action_plan_id' => $plan->id,
            'title' => 'Axe 1',
            'code' => 'AXE-SUIVI-001',
            'order' => 1,
        ]);

        return PlanAction::query()->create([
            'axis_id' => $axis->id,
            'title' => 'Action prioritaire',
            'code' => 'ACT-SUIVI-001',
            'status' => 'active',
            'priority' => 1,
            'progress_rate' => 20,
        ]);
    }
}

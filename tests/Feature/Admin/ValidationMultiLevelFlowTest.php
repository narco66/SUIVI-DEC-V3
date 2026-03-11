<?php

namespace Tests\Feature\Admin;

use App\Models\CommunitySession;
use App\Models\Decision;
use App\Models\DecisionCategory;
use App\Models\DecisionType;
use App\Models\Domain;
use App\Models\Organ;
use App\Models\User;
use App\Models\ValidationRequest;
use App\Models\ValidationStep;
use App\Models\ValidationWorkflow;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ValidationMultiLevelFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_validation_progresses_to_next_level_before_final_approval(): void
    {
        $this->seed(RbacSeeder::class);

        $requester = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $requester->assignRole('administrateur-metier');

        $approverLevel1 = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $approverLevel1->assignRole('commissaire');

        $approverLevel2 = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $approverLevel2->assignRole('presidence');

        $decision = $this->createDecision($requester);
        $workflow = ValidationWorkflow::factory()->create(['code' => 'WF-MLVL-001']);
        ValidationStep::factory()->create([
            'workflow_id' => $workflow->id,
            'level' => 1,
            'role_name' => 'commissaire',
        ]);
        ValidationStep::factory()->create([
            'workflow_id' => $workflow->id,
            'level' => 2,
            'role_name' => 'presidence',
        ]);

        $validation = ValidationRequest::query()->create([
            'workflow_id' => $workflow->id,
            'validatable_type' => $decision->getMorphClass(),
            'validatable_id' => $decision->id,
            'requested_by' => $requester->id,
            'status' => 'submitted',
            'current_level' => 1,
            'submitted_at' => now(),
        ]);

        $step1 = $this->actingAs($approverLevel1)->post(route('admin.validations.approve', $validation), [
            'comment' => 'Niveau 1 valide',
        ]);
        $step1->assertRedirect(route('admin.validations.index'));
        $this->assertDatabaseHas('validation_requests', [
            'id' => $validation->id,
            'status' => 'submitted',
            'current_level' => 2,
        ]);

        $step2 = $this->actingAs($approverLevel2)->post(route('admin.validations.approve', $validation), [
            'comment' => 'Niveau 2 valide',
        ]);
        $step2->assertRedirect(route('admin.validations.index'));
        $this->assertDatabaseHas('validation_requests', [
            'id' => $validation->id,
            'status' => 'approved',
            'current_level' => null,
        ]);
        $this->assertDatabaseHas('decisions', [
            'id' => $decision->id,
            'status' => 'validated',
        ]);
    }

    private function createDecision(User $author): Decision
    {
        $organ = Organ::query()->create([
            'name' => 'Organe Multi Niveau',
            'code' => 'ORG-MLVL',
            'level' => 'Strategique',
        ]);

        $session = CommunitySession::query()->create([
            'organ_id' => $organ->id,
            'code' => 'SES-MLVL-001',
            'type' => 'Ordinaire',
            'title' => 'Session Multi Niveau',
            'date_start' => '2026-03-20',
            'status' => 'held',
            'created_by' => $author->id,
        ]);

        $type = DecisionType::query()->create([
            'name' => 'Decision',
            'code' => 'DEC-MLVL',
        ]);

        $category = DecisionCategory::query()->create([
            'name' => 'Categorie MLVL',
            'code' => 'CAT-MLVL',
        ]);

        $domain = Domain::query()->create([
            'name' => 'Domaine MLVL',
            'code' => 'DOM-MLVL',
        ]);

        return Decision::query()->create([
            'session_id' => $session->id,
            'code' => 'DEC-MLVL-001',
            'title' => 'Decision Multi Niveau',
            'type_id' => $type->id,
            'category_id' => $category->id,
            'domain_id' => $domain->id,
            'status' => 'active',
            'created_by' => $author->id,
        ]);
    }
}

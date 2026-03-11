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

class ValidationManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_without_validation_permissions_cannot_access_validations_admin(): void
    {
        $this->seed(RbacSeeder::class);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $user->assignRole('lecteur-audit');

        $response = $this->actingAs($user)->get(route('admin.validations.index'));
        $response->assertForbidden();
    }

    public function test_admin_can_create_and_submit_validation_request(): void
    {
        $this->seed(RbacSeeder::class);

        $admin = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $admin->assignRole('administrateur-metier');

        $decision = $this->createDecision($admin);
        $workflow = $this->createWorkflow('administrateur-metier');

        $createResponse = $this->actingAs($admin)->post(route('admin.validations.store'), [
            'workflow_id' => $workflow->id,
            'validatable_type' => 'decision',
            'validatable_id' => $decision->id,
            'justification' => 'Pret pour validation hierarchique.',
        ]);
        $createResponse->assertRedirect(route('admin.validations.index'));

        $validation = ValidationRequest::query()->firstOrFail();

        $submitResponse = $this->actingAs($admin)->post(route('admin.validations.submit', $validation));
        $submitResponse->assertRedirect(route('admin.validations.index'));
        $this->assertDatabaseHas('validation_requests', [
            'id' => $validation->id,
            'status' => 'submitted',
            'current_level' => 1,
        ]);
    }

    public function test_commissioner_can_approve_submitted_validation_at_its_level(): void
    {
        $this->seed(RbacSeeder::class);

        $requester = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $requester->assignRole('administrateur-metier');

        $approver = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $approver->assignRole('commissaire');

        $decision = $this->createDecision($requester);
        $workflow = $this->createWorkflow('commissaire');

        $validation = ValidationRequest::query()->create([
            'workflow_id' => $workflow->id,
            'validatable_type' => $decision->getMorphClass(),
            'validatable_id' => $decision->id,
            'requested_by' => $requester->id,
            'status' => 'submitted',
            'current_level' => 1,
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($approver)->post(route('admin.validations.approve', $validation), [
            'comment' => 'Validation conforme.',
        ]);

        $response->assertRedirect(route('admin.validations.index'));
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

    public function test_validation_index_supports_filters(): void
    {
        $this->seed(RbacSeeder::class);

        $admin = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $admin->assignRole('administrateur-metier');

        $requesterA = User::factory()->create();
        $requesterB = User::factory()->create();

        $workflow = $this->createWorkflow('administrateur-metier');
        $decision = $this->createDecision($admin);

        $matching = ValidationRequest::query()->create([
            'workflow_id' => $workflow->id,
            'validatable_type' => $decision->getMorphClass(),
            'validatable_id' => $decision->id,
            'requested_by' => $requesterA->id,
            'status' => 'submitted',
            'current_level' => 1,
            'submitted_at' => now(),
        ]);

        $notMatching = ValidationRequest::query()->create([
            'workflow_id' => $workflow->id,
            'validatable_type' => $decision->getMorphClass(),
            'validatable_id' => $decision->id,
            'requested_by' => $requesterB->id,
            'status' => 'draft',
            'current_level' => null,
            'submitted_at' => null,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.validations.index', [
            'status' => 'submitted',
            'requested_by' => $requesterA->id,
        ]));

        $response->assertOk();
        $response->assertSeeText('#'.$matching->id);
        $response->assertDontSeeText('#'.$notMatching->id);
    }

    public function test_validation_index_can_filter_my_pending_approvals(): void
    {
        $this->seed(RbacSeeder::class);

        $requester = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $requester->assignRole('administrateur-metier');

        $approver = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $approver->assignRole('commissaire');

        $decision = $this->createDecision($requester);
        $workflowForApprover = $this->createWorkflow('commissaire');
        $workflowOtherRole = $this->createWorkflow('presidence');

        $pendingForApprover = ValidationRequest::query()->create([
            'workflow_id' => $workflowForApprover->id,
            'validatable_type' => $decision->getMorphClass(),
            'validatable_id' => $decision->id,
            'requested_by' => $requester->id,
            'status' => 'submitted',
            'current_level' => 1,
            'submitted_at' => now(),
        ]);

        $pendingForOtherRole = ValidationRequest::query()->create([
            'workflow_id' => $workflowOtherRole->id,
            'validatable_type' => $decision->getMorphClass(),
            'validatable_id' => $decision->id,
            'requested_by' => $requester->id,
            'status' => 'submitted',
            'current_level' => 1,
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($approver)->get(route('admin.validations.index', [
            'preset' => 'my-pending',
        ]));

        $response->assertOk();
        $response->assertSeeText('#'.$pendingForApprover->id);
        $response->assertDontSeeText('#'.$pendingForOtherRole->id);
    }

    private function createWorkflow(string $roleName): ValidationWorkflow
    {
        $workflow = ValidationWorkflow::query()->create([
            'code' => 'WF-TST-'.strtoupper($roleName).'-'.str_replace('.', '', (string) microtime(true)),
            'name' => 'Circuit de test',
            'is_active' => true,
        ]);

        ValidationStep::query()->create([
            'workflow_id' => $workflow->id,
            'level' => 1,
            'name' => 'Niveau 1',
            'role_name' => $roleName,
            'min_approvals' => 1,
            'is_mandatory' => true,
        ]);

        return $workflow;
    }

    private function createDecision(User $author): Decision
    {
        $organ = Organ::query()->create([
            'name' => 'Organe Validation',
            'code' => 'ORG-VAL',
            'level' => 'Strategique',
        ]);

        $session = CommunitySession::query()->create([
            'organ_id' => $organ->id,
            'code' => 'SES-VAL-001',
            'type' => 'Ordinaire',
            'title' => 'Session de validation',
            'date_start' => '2026-03-18',
            'status' => 'held',
            'created_by' => $author->id,
        ]);

        $type = DecisionType::query()->create([
            'name' => 'Decision',
            'code' => 'DEC-TST-'.str_replace('.', '', (string) microtime(true)),
        ]);

        $category = DecisionCategory::query()->create([
            'name' => 'Categorie',
            'code' => 'CAT-TST-'.str_replace('.', '', (string) microtime(true)),
        ]);

        $domain = Domain::query()->create([
            'name' => 'Domaine',
            'code' => 'DOM-TST-'.str_replace('.', '', (string) microtime(true)),
        ]);

        return Decision::query()->create([
            'session_id' => $session->id,
            'code' => 'DEC-VAL-'.str_replace('.', '', (string) microtime(true)),
            'title' => 'Decision soumise a validation',
            'type_id' => $type->id,
            'category_id' => $category->id,
            'domain_id' => $domain->id,
            'status' => 'active',
            'created_by' => $author->id,
        ]);
    }
}

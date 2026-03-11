<?php

namespace Database\Seeders;

use App\Models\Decision;
use App\Models\OperationalUpdate;
use App\Models\User;
use App\Models\ValidationAction;
use App\Models\ValidationRequest;
use App\Models\ValidationWorkflow;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

class ValidationDemoSeeder extends Seeder
{
    public function run(): void
    {
        $stdWorkflow = ValidationWorkflow::query()->where('code', 'WF-CEEAC-STD')->first();
        $fastWorkflow = ValidationWorkflow::query()->where('code', 'WF-CEEAC-FAST')->first();

        if (! $stdWorkflow) {
            return;
        }

        $requesters = User::query()->role(['administrateur-metier', 'responsable-operationnel'])->get();
        $reviewers = User::query()->role(['commissaire', 'validateur', 'secretaire-general', 'presidence'])->get();

        foreach (Decision::query()->inRandomOrder()->limit(55)->get() as $decision) {
            $this->createValidationFlow(
                validatableType: $decision->getMorphClass(),
                validatableId: $decision->id,
                workflow: $stdWorkflow,
                requesterPool: $requesters,
                reviewerPool: $reviewers,
            );
        }

        $targetWorkflow = $fastWorkflow ?? $stdWorkflow;

        foreach (OperationalUpdate::query()->whereIn('validation_state', ['submitted', 'approved', 'rejected'])->inRandomOrder()->limit(220)->get() as $update) {
            $this->createValidationFlow(
                validatableType: $update->getMorphClass(),
                validatableId: $update->id,
                workflow: $targetWorkflow,
                requesterPool: $requesters,
                reviewerPool: $reviewers,
            );
        }
    }

    private function createValidationFlow(
        string $validatableType,
        int $validatableId,
        ValidationWorkflow $workflow,
        $requesterPool,
        $reviewerPool
    ): void {
        $statusProfile = fake()->randomElement(['submitted', 'approved', 'rejected', 'submitted', 'approved']);
        $submittedAt = CarbonImmutable::now()->subDays(fake()->numberBetween(2, 180));
        $steps = $workflow->steps()->get();
        $maxLevel = (int) $steps->max('level');

        $currentLevel = null;
        $closedAt = null;
        $finalComment = null;
        if ($statusProfile === 'submitted') {
            $currentLevel = fake()->numberBetween(1, max(1, $maxLevel));
        } else {
            $closedAt = $submittedAt->addDays(fake()->numberBetween(1, 20));
            $finalComment = $statusProfile === 'approved'
                ? 'Validation finale accordee. Les exigences de conformite sont satisfaites.'
                : 'Validation rejetee. Completer les justificatifs et reprendre la soumission.';
        }

        $request = ValidationRequest::query()->create([
            'workflow_id' => $workflow->id,
            'validatable_type' => $validatableType,
            'validatable_id' => $validatableId,
            'requested_by' => $requesterPool->random()->id,
            'status' => $statusProfile,
            'current_level' => $currentLevel,
            'justification' => 'Demande de validation conformement au workflow institutionnel de la CEEAC.',
            'submitted_at' => $submittedAt,
            'closed_at' => $closedAt,
            'final_comment' => $finalComment,
        ]);

        ValidationAction::query()->create([
            'validation_request_id' => $request->id,
            'validation_step_id' => null,
            'acted_by' => $request->requested_by,
            'action' => 'submitted',
            'comment' => 'Soumission initiale de la demande avec pieces justificatives.',
            'acted_at' => $submittedAt,
        ]);

        if ($statusProfile === 'submitted') {
            $levelsToCreate = max(1, min($maxLevel, (int) $currentLevel - 1));
            $activeSteps = $steps->where('level', '<=', $levelsToCreate);

            foreach ($activeSteps as $step) {
                ValidationAction::query()->create([
                    'validation_request_id' => $request->id,
                    'validation_step_id' => $step->id,
                    'acted_by' => $reviewerPool->random()->id,
                    'action' => 'approved',
                    'comment' => 'Niveau valide, transmission au niveau suivant.',
                    'acted_at' => $submittedAt->addDays(fake()->numberBetween(1, 8)),
                ]);
            }

            return;
        }

        foreach ($steps as $step) {
            $actionType = 'approved';
            $comment = 'Validation du niveau conformement au cadre de controle.';
            if ($statusProfile === 'rejected' && $step->level === $steps->max('level')) {
                $actionType = 'rejected';
                $comment = 'Insuffisance de preuves d execution, reprise demandee.';
            }

            ValidationAction::query()->create([
                'validation_request_id' => $request->id,
                'validation_step_id' => $step->id,
                'acted_by' => $reviewerPool->random()->id,
                'action' => $actionType,
                'comment' => $comment,
                'acted_at' => $submittedAt->addDays(fake()->numberBetween($step->level, $step->level + 15)),
            ]);
        }
    }
}

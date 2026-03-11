<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\ActorAssignment;
use App\Models\Country;
use App\Models\Deliverable;
use App\Models\Institution;
use App\Models\OperationalUpdate;
use App\Models\PlanAction;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

class AssignmentAndOperationalSeeder extends Seeder
{
    public function run(): void
    {
        $institutions = Institution::query()->pluck('id');
        $countries = Country::query()->pluck('id');
        $responsibles = User::query()->role(['responsable-operationnel', 'point-focal'])->get();
        $contributors = User::query()->role(['administrateur-metier', 'commissaire'])->get();
        $validators = User::query()->role(['validateur', 'commissaire', 'secretaire-general'])->get();

        $assignmentsByAction = collect();
        foreach (PlanAction::query()->with('activities')->get() as $action) {
            $owner = $responsibles->isNotEmpty() ? $responsibles->random() : $contributors->random();

            $ownerAssignment = ActorAssignment::query()->create([
                'assignable_type' => $action->getMorphClass(),
                'assignable_id' => $action->id,
                'user_id' => $owner->id,
                'institution_id' => $institutions->isNotEmpty() ? $institutions->random() : null,
                'country_id' => $countries->isNotEmpty() ? $countries->random() : null,
                'type' => 'owner',
                'start_date' => $action->start_date?->toDateString(),
                'end_date' => $action->end_date?->toDateString(),
                'notes' => 'Responsable principal de la conduite de l action.',
                'created_by' => $contributors->random()->id,
            ]);

            $assignmentsByAction->put($action->id, $ownerAssignment);

            if ($action->activities->isNotEmpty()) {
                foreach ($action->activities as $activity) {
                    $this->assignActivity($activity, $ownerAssignment, $responsibles, $contributors, $institutions, $countries);
                }
            }
        }

        $this->seedOperationalUpdates($assignmentsByAction, $validators);
    }

    private function assignActivity(
        Activity $activity,
        ActorAssignment $parentAssignment,
        $responsibles,
        $contributors,
        $institutions,
        $countries
    ): void {
        $main = $responsibles->isNotEmpty() ? $responsibles->random() : $contributors->random();

        ActorAssignment::query()->create([
            'assignable_type' => $activity->getMorphClass(),
            'assignable_id' => $activity->id,
            'user_id' => $main->id,
            'institution_id' => $institutions->isNotEmpty() ? $institutions->random() : null,
            'country_id' => $countries->isNotEmpty() ? $countries->random() : null,
            'type' => 'owner',
            'start_date' => $activity->start_date?->toDateString(),
            'end_date' => $activity->end_date?->toDateString(),
            'notes' => 'Execution operationnelle de l activite.',
            'created_by' => $parentAssignment->created_by,
        ]);

        if (fake()->boolean(35)) {
            $copilot = $contributors->random();
            ActorAssignment::query()->create([
                'assignable_type' => $activity->getMorphClass(),
                'assignable_id' => $activity->id,
                'user_id' => $copilot->id,
                'institution_id' => $institutions->isNotEmpty() ? $institutions->random() : null,
                'country_id' => $countries->isNotEmpty() ? $countries->random() : null,
                'type' => 'stakeholder',
                'start_date' => $activity->start_date?->toDateString(),
                'end_date' => $activity->end_date?->toDateString(),
                'notes' => 'Partie prenante associee a la coordination et au suivi.',
                'created_by' => $parentAssignment->created_by,
            ]);
        }
    }

    private function seedOperationalUpdates($assignmentsByAction, $validators): void
    {
        $profiles = [
            [
                'status' => 'in_progress',
                'progress_min' => 35,
                'progress_max' => 70,
                'validation_state' => 'submitted',
                'achievements' => 'Les activites planifiees du trimestre sont executees selon le chronogramme valide.',
                'blockers' => null,
                'risks' => 'Risque de decalage lie au rythme de transmission des donnees nationales.',
                'corrective' => 'Mise en place d un canevas de reporting hebdomadaire.',
                'next_step' => 'Finaliser la consolidation regionale et preparer la note de validation.',
            ],
            [
                'status' => 'at_risk',
                'progress_min' => 20,
                'progress_max' => 50,
                'validation_state' => 'submitted',
                'achievements' => 'Le cadrage technique est finalise et les premiers livrables sont produits.',
                'blockers' => 'Retards logistiques sur la collecte de preuves terrain.',
                'risks' => 'Risque de depassement de delai pour les activites inter-etats.',
                'corrective' => 'Replanification ciblee et mobilisation de points focaux additionnels.',
                'next_step' => 'Organiser une reunion de rattrapage avec les directions concernees.',
            ],
            [
                'status' => 'blocked',
                'progress_min' => 5,
                'progress_max' => 35,
                'validation_state' => 'draft',
                'achievements' => 'La phase preparatoire est documentee mais l execution est interrompue.',
                'blockers' => 'Absence de validation budgetaire pour la mission regionale.',
                'risks' => 'Impact negatif sur les objectifs du plan d action annuel.',
                'corrective' => 'Arbitrage sollicite aupres du Secretariat General.',
                'next_step' => 'Soumettre une note d escalade et un scenario de mitigation.',
            ],
            [
                'status' => 'completed',
                'progress_min' => 100,
                'progress_max' => 100,
                'validation_state' => 'approved',
                'achievements' => 'L ensemble des taches prevues est realise et documente.',
                'blockers' => null,
                'risks' => null,
                'corrective' => 'Aucune mesure corrective requise.',
                'next_step' => 'Archiver les preuves et capitaliser les bonnes pratiques.',
            ],
        ];

        $reporters = User::query()->role(['responsable-operationnel', 'point-focal', 'administrateur-metier'])->get();

        foreach (PlanAction::query()->get() as $action) {
            $assignment = $assignmentsByAction->get($action->id);
            $updatesCount = 1;
            $this->createUpdatesForTrackable($action, $assignment?->id, $updatesCount, $profiles, $reporters, $validators);
        }

        foreach (Activity::query()->with('deliverables')->get() as $activity) {
            $assignment = ActorAssignment::query()
                ->where('assignable_type', $activity->getMorphClass())
                ->where('assignable_id', $activity->id)
                ->orderBy('id')
                ->first();

            $updatesCount = fake()->boolean(20) ? 2 : 1;
            $this->createUpdatesForTrackable($activity, $assignment?->id, $updatesCount, $profiles, $reporters, $validators);

            foreach ($activity->deliverables as $deliverable) {
                if (fake()->boolean(20)) {
                    $this->createUpdatesForTrackable($deliverable, null, 1, $profiles, $reporters, $validators);
                }
            }
        }
    }

    private function createUpdatesForTrackable($trackable, ?int $assignmentId, int $count, array $profiles, $reporters, $validators): void
    {
        for ($i = 0; $i < $count; $i++) {
            $profile = $profiles[array_rand($profiles)];
            $reportDate = CarbonImmutable::now()->subDays(fake()->numberBetween(1, 240));
            $validationState = $profile['validation_state'];
            $validatedBy = null;
            $validatedAt = null;
            $validationComment = null;

            if ($validationState === 'approved' && $validators->isNotEmpty()) {
                $validatedBy = $validators->random()->id;
                $validatedAt = $reportDate->addDays(fake()->numberBetween(1, 10));
                $validationComment = 'Validation approuvee au regard des preuves transmises.';
            } elseif ($validationState === 'submitted') {
                $validationComment = 'En attente de revue hierarchique.';
            }

            OperationalUpdate::query()->create([
                'trackable_type' => $trackable->getMorphClass(),
                'trackable_id' => $trackable->id,
                'actor_assignment_id' => $assignmentId,
                'reported_by' => $reporters->random()->id,
                'report_date' => $reportDate->toDateString(),
                'status' => $profile['status'],
                'progress_rate' => fake()->randomFloat(2, $profile['progress_min'], $profile['progress_max']),
                'validation_state' => $validationState,
                'achievements' => $profile['achievements'],
                'blockers' => $profile['blockers'],
                'risks' => $profile['risks'],
                'corrective_actions' => $profile['corrective'],
                'next_step' => $profile['next_step'],
                'next_due_date' => $reportDate->addDays(fake()->numberBetween(15, 90))->toDateString(),
                'evidence' => fake()->randomElement([
                    'PV de reunion technique et fiches de mission',
                    'Tableau de suivi consolide et correspondances',
                    'Rapport de terrain avec preuves photo',
                    'Note de service et feuille de presence',
                ]),
                'validated_by' => $validatedBy,
                'validated_at' => $validatedAt,
                'validation_comment' => $validationComment,
            ]);
        }
    }
}

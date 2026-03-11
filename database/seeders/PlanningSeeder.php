<?php

namespace Database\Seeders;

use App\Models\ActionPlan;
use App\Models\Activity;
use App\Models\Decision;
use App\Models\Deliverable;
use App\Models\Direction;
use App\Models\Milestone;
use App\Models\PlanAction;
use App\Models\StrategicAxis;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

class PlanningSeeder extends Seeder
{
    public function run(): void
    {
        $directions = Direction::query()->pluck('id');
        $axisIndex = 1;
        $actionIndex = 1;
        $activityIndex = 1;

        $decisions = Decision::query()
            ->whereIn('status', ['active', 'in_progress', 'validated', 'closed'])
            ->orderBy('id')
            ->get();

        foreach ($decisions as $decision) {
            $decisionStatus = is_string($decision->status) ? $decision->status : $decision->status->value;
            $planStatus = $this->resolvePlanStatus($decisionStatus, (float) $decision->progress_rate);
            $planStart = CarbonImmutable::parse($decision->date_adoption ?? now()->subMonths(6));
            $planEnd = CarbonImmutable::parse($decision->date_echeance ?? now()->addMonths(12));

            $plan = ActionPlan::query()->updateOrCreate(
                ['decision_id' => $decision->id],
                [
                    'title' => 'Plan de mise en oeuvre - '.$decision->code,
                    'description' => 'Plan consolide de declinaison operationnelle de la decision communautaire.',
                    'start_date' => $planStart->toDateString(),
                    'end_date' => $planEnd->toDateString(),
                    'status' => $planStatus,
                ]
            );

            $axisCount = fake()->numberBetween(2, 3);

            for ($axisOrder = 1; $axisOrder <= $axisCount; $axisOrder++) {
                $axis = StrategicAxis::query()->create([
                    'action_plan_id' => $plan->id,
                    'title' => $this->axisTitle($axisOrder),
                    'code' => sprintf('AXE-%04d', $axisIndex),
                    'order' => $axisOrder,
                    'description' => 'Axe strategique de deploiement avec objectifs mesurables.',
                ]);
                $axisIndex++;

                $actionsCount = fake()->numberBetween(1, 3);
                for ($a = 0; $a < $actionsCount; $a++) {
                    $actionStatus = $this->resolveActionStatus($decisionStatus, $decision->date_echeance, (float) $decision->progress_rate);
                    $actionStart = $planStart->addDays(fake()->numberBetween(0, 120));
                    $actionEnd = $actionStart->addDays(fake()->numberBetween(45, 210));
                    $actionProgress = $this->progressByStatus($actionStatus);

                    $action = PlanAction::query()->create([
                        'axis_id' => $axis->id,
                        'title' => $this->actionTitle($axisOrder, $a + 1),
                        'code' => sprintf('ACT-%05d', $actionIndex),
                        'description' => 'Action prioritaire inscrite au dispositif de suivi institutionnel.',
                        'start_date' => $actionStart->toDateString(),
                        'end_date' => $actionEnd->toDateString(),
                        'priority' => fake()->numberBetween(1, 5),
                        'status' => $actionStatus,
                        'progress_rate' => $actionProgress,
                    ]);
                    $actionIndex++;

                    $activitiesCount = fake()->numberBetween(1, 3);
                    for ($k = 0; $k < $activitiesCount; $k++) {
                        $activityStatus = $this->resolveActivityStatus($actionStatus);
                        $activityStart = $actionStart->addDays(fake()->numberBetween(0, 45));
                        $activityEnd = $activityStart->addDays(fake()->numberBetween(20, 120));
                        $activityProgress = $this->progressByStatus($activityStatus);

                        $activity = Activity::query()->create([
                            'action_id' => $action->id,
                            'title' => $this->activityTitle($k + 1),
                            'code' => sprintf('ATV-%05d', $activityIndex),
                            'description' => 'Activite operationnelle assortie d echeances, budget et responsabilites.',
                            'start_date' => $activityStart->toDateString(),
                            'end_date' => $activityEnd->toDateString(),
                            'budget' => fake()->randomFloat(2, 25000, 950000),
                            'status' => $activityStatus,
                            'progress_rate' => $activityProgress,
                            'direction_id' => $directions->isNotEmpty() ? $directions->random() : null,
                        ]);
                        $activityIndex++;

                        $this->seedMilestones($activity, $activityStatus, $activityStart, $activityEnd);
                        $this->seedDeliverables($activity, $activityStatus, $activityEnd);
                    }
                }
            }
        }
    }

    private function resolvePlanStatus(string $decisionStatus, float $decisionProgress): string
    {
        if ($decisionStatus === 'closed' || $decisionProgress >= 100) {
            return 'completed';
        }

        if ($decisionStatus === 'active' || $decisionStatus === 'in_progress' || $decisionStatus === 'validated') {
            return fake()->randomElement(['active', 'active', 'draft']);
        }

        return 'draft';
    }

    private function resolveActionStatus(string $decisionStatus, $decisionDeadline, float $decisionProgress): string
    {
        if ($decisionStatus === 'closed') {
            return fake()->randomElement(['completed', 'completed', 'active']);
        }

        if ($decisionDeadline && CarbonImmutable::parse($decisionDeadline)->isPast() && $decisionProgress < 70) {
            return fake()->randomElement(['blocked', 'active', 'blocked']);
        }

        return fake()->randomElement(['active', 'active', 'completed', 'blocked']);
    }

    private function resolveActivityStatus(string $actionStatus): string
    {
        return match ($actionStatus) {
            'completed' => fake()->randomElement(['completed', 'completed', 'active']),
            'blocked' => fake()->randomElement(['blocked', 'active', 'blocked']),
            default => fake()->randomElement(['active', 'active', 'draft', 'completed']),
        };
    }

    private function progressByStatus(string $status): float
    {
        return match ($status) {
            'draft' => fake()->randomFloat(2, 0, 15),
            'active', 'in_progress' => fake()->randomFloat(2, 20, 85),
            'blocked' => fake()->randomFloat(2, 5, 55),
            'completed', 'closed' => 100.00,
            'cancelled' => fake()->randomFloat(2, 0, 35),
            default => fake()->randomFloat(2, 0, 80),
        };
    }

    private function seedMilestones(Activity $activity, string $activityStatus, CarbonImmutable $start, CarbonImmutable $end): void
    {
        $count = fake()->boolean(35) ? 1 : 0;
        if (fake()->boolean(8)) {
            $count = 2;
        }

        for ($i = 1; $i <= $count; $i++) {
            $expected = $start->addDays(fake()->numberBetween(10, max(15, $start->diffInDays($end))));
            $status = match ($activityStatus) {
                'completed' => fake()->randomElement(['achieved', 'achieved', 'late']),
                'blocked' => fake()->randomElement(['late', 'pending']),
                default => fake()->randomElement(['pending', 'achieved', 'late']),
            };

            Milestone::query()->create([
                'activity_id' => $activity->id,
                'title' => "Jalon {$i} - verification de mise en oeuvre",
                'expected_date' => $expected->toDateString(),
                'achieved_date' => $status === 'achieved' ? $expected->subDays(fake()->numberBetween(0, 15))->toDateString() : null,
                'status' => $status,
            ]);
        }
    }

    private function seedDeliverables(Activity $activity, string $activityStatus, CarbonImmutable $activityEnd): void
    {
        $count = fake()->boolean(35) ? 1 : 0;
        if (fake()->boolean(5)) {
            $count = 2;
        }

        for ($i = 1; $i <= $count; $i++) {
            $status = match ($activityStatus) {
                'completed' => fake()->randomElement(['validated', 'validated', 'submitted']),
                'blocked' => fake()->randomElement(['pending', 'rejected']),
                default => fake()->randomElement(['pending', 'submitted', 'validated']),
            };

            Deliverable::query()->create([
                'activity_id' => $activity->id,
                'title' => "Livrable {$i} - dossier de resultat",
                'description' => 'Livrable attendu dans le cadre du plan d action institutionnel.',
                'expected_date' => $activityEnd->addDays(fake()->numberBetween(-15, 40))->toDateString(),
                'status' => $status,
            ]);
        }
    }

    private function axisTitle(int $order): string
    {
        $titles = [
            1 => 'Pilotage institutionnel et coordination',
            2 => 'Execution technique et accompagnement des Etats membres',
            3 => 'Suivi-evaluation, reporting et capitalisation',
        ];

        return $titles[$order] ?? 'Axe strategique complementaire';
    }

    private function actionTitle(int $axisOrder, int $rank): string
    {
        $libraries = [
            1 => [
                'Structurer le dispositif regional de gouvernance',
                'Renforcer la coordination interdepartementale',
                'Consolider les directives de pilotage',
            ],
            2 => [
                'Deployer les activites prioritaires dans les directions techniques',
                'Appuyer l execution nationale des engagements communautaires',
                'Harmoniser les outils de suivi operationnel',
            ],
            3 => [
                'Produire les tableaux de bord de performance',
                'Assurer la traçabilite des preuves de mise en oeuvre',
                'Formaliser les rapports analytiques periodiques',
            ],
        ];

        return $libraries[$axisOrder][$rank - 1] ?? 'Action de mise en oeuvre';
    }

    private function activityTitle(int $rank): string
    {
        $titles = [
            1 => 'Preparation technique et cadrage de l activite',
            2 => 'Execution coordonnee avec les parties prenantes',
            3 => 'Consolidation des resultats et transmission des preuves',
        ];

        return $titles[$rank] ?? 'Activite de suivi institutionnel';
    }
}

<?php

namespace Database\Seeders;

use App\Models\ValidationStep;
use App\Models\ValidationWorkflow;
use Illuminate\Database\Seeder;

class ValidationWorkflowSeeder extends Seeder
{
    public function run(): void
    {
        $workflows = [
            [
                'code' => 'WF-CEEAC-STD',
                'name' => 'Circuit standard CEEAC',
                'description' => 'Flux de validation institutionnel en trois niveaux.',
                'is_active' => true,
                'steps' => [
                    ['level' => 1, 'name' => 'Revue metier', 'role_name' => 'administrateur-metier', 'min_approvals' => 1, 'is_mandatory' => true],
                    ['level' => 2, 'name' => 'Validation sectorielle', 'role_name' => 'commissaire', 'min_approvals' => 1, 'is_mandatory' => true],
                    ['level' => 3, 'name' => 'Validation strategique', 'role_name' => 'presidence', 'min_approvals' => 1, 'is_mandatory' => true],
                ],
            ],
            [
                'code' => 'WF-CEEAC-FAST',
                'name' => 'Circuit accelere technique',
                'description' => 'Flux allege pour validations techniques urgentes.',
                'is_active' => true,
                'steps' => [
                    ['level' => 1, 'name' => 'Revue operationnelle', 'role_name' => 'responsable-operationnel', 'min_approvals' => 1, 'is_mandatory' => true],
                    ['level' => 2, 'name' => 'Validation finale', 'role_name' => 'secretaire-general', 'min_approvals' => 1, 'is_mandatory' => true],
                ],
            ],
        ];

        foreach ($workflows as $workflowData) {
            $workflow = ValidationWorkflow::query()->updateOrCreate(
                ['code' => $workflowData['code']],
                [
                    'name' => $workflowData['name'],
                    'description' => $workflowData['description'],
                    'is_active' => $workflowData['is_active'],
                ]
            );

            foreach ($workflowData['steps'] as $stepData) {
                ValidationStep::query()->updateOrCreate(
                    [
                        'workflow_id' => $workflow->id,
                        'level' => $stepData['level'],
                    ],
                    [
                        'name' => $stepData['name'],
                        'role_name' => $stepData['role_name'],
                        'min_approvals' => $stepData['min_approvals'],
                        'is_mandatory' => $stepData['is_mandatory'],
                    ]
                );
            }
        }
    }
}

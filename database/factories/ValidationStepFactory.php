<?php

namespace Database\Factories;

use App\Models\ValidationStep;
use App\Models\ValidationWorkflow;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ValidationStep>
 */
class ValidationStepFactory extends Factory
{
    protected $model = ValidationStep::class;

    public function definition(): array
    {
        return [
            'workflow_id' => ValidationWorkflow::query()->value('id') ?? ValidationWorkflow::factory(),
            'level' => fake()->numberBetween(1, 3),
            'name' => 'Etape '.fake()->sentence(2),
            'role_name' => fake()->randomElement(['administrateur-metier', 'commissaire', 'presidence']),
            'min_approvals' => 1,
            'is_mandatory' => true,
        ];
    }
}

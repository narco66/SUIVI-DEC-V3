<?php

namespace Database\Factories;

use App\Models\Decision;
use App\Models\User;
use App\Models\ValidationRequest;
use App\Models\ValidationWorkflow;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ValidationRequest>
 */
class ValidationRequestFactory extends Factory
{
    protected $model = ValidationRequest::class;

    public function definition(): array
    {
        return [
            'workflow_id' => ValidationWorkflow::query()->value('id') ?? ValidationWorkflow::factory(),
            'validatable_type' => Decision::class,
            'validatable_id' => Decision::query()->value('id') ?? Decision::factory(),
            'requested_by' => User::query()->value('id') ?? User::factory(),
            'status' => fake()->randomElement(['draft', 'submitted', 'approved', 'rejected']),
            'current_level' => fake()->numberBetween(1, 3),
            'justification' => fake()->sentence(),
            'submitted_at' => fake()->dateTimeBetween('-2 months', 'now'),
            'closed_at' => null,
            'final_comment' => null,
        ];
    }
}

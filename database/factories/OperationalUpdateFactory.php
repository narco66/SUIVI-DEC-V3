<?php

namespace Database\Factories;

use App\Models\OperationalUpdate;
use App\Models\PlanAction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OperationalUpdate>
 */
class OperationalUpdateFactory extends Factory
{
    protected $model = OperationalUpdate::class;

    public function definition(): array
    {
        return [
            'trackable_type' => PlanAction::class,
            'trackable_id' => PlanAction::query()->value('id') ?? PlanAction::factory(),
            'actor_assignment_id' => null,
            'reported_by' => User::query()->value('id') ?? User::factory(),
            'report_date' => fake()->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
            'status' => fake()->randomElement(['not_started', 'in_progress', 'at_risk', 'blocked', 'completed']),
            'progress_rate' => fake()->randomFloat(2, 0, 100),
            'validation_state' => fake()->randomElement(['draft', 'submitted', 'approved', 'rejected']),
            'achievements' => fake()->optional()->sentence(),
            'blockers' => fake()->optional()->sentence(),
            'risks' => fake()->optional()->sentence(),
            'corrective_actions' => fake()->optional()->sentence(),
            'next_step' => fake()->optional()->sentence(),
            'next_due_date' => fake()->optional()->dateTimeBetween('now', '+60 days')?->format('Y-m-d'),
            'evidence' => fake()->optional()->word(),
            'validated_by' => null,
            'validated_at' => null,
            'validation_comment' => null,
        ];
    }
}

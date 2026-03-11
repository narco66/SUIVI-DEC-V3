<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\ValidationAction;
use App\Models\ValidationRequest;
use App\Models\ValidationStep;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ValidationAction>
 */
class ValidationActionFactory extends Factory
{
    protected $model = ValidationAction::class;

    public function definition(): array
    {
        return [
            'validation_request_id' => ValidationRequest::query()->value('id') ?? ValidationRequest::factory(),
            'validation_step_id' => ValidationStep::query()->value('id') ?? ValidationStep::factory(),
            'acted_by' => User::query()->value('id') ?? User::factory(),
            'action' => fake()->randomElement(['submitted', 'approved', 'rejected', 'requested_changes']),
            'comment' => fake()->sentence(12),
            'acted_at' => CarbonImmutable::instance(fake()->dateTimeBetween('-6 months', 'now')),
        ];
    }
}

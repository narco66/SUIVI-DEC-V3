<?php

namespace Database\Factories;

use App\Models\ActorAssignment;
use App\Models\Country;
use App\Models\Institution;
use App\Models\PlanAction;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ActorAssignment>
 */
class ActorAssignmentFactory extends Factory
{
    protected $model = ActorAssignment::class;

    public function definition(): array
    {
        $startDate = CarbonImmutable::instance(fake()->dateTimeBetween('-8 months', '+1 month'));

        return [
            'assignable_type' => PlanAction::class,
            'assignable_id' => PlanAction::query()->value('id') ?? PlanAction::factory(),
            'user_id' => User::query()->value('id') ?? User::factory(),
            'institution_id' => Institution::query()->value('id'),
            'country_id' => Country::query()->value('id'),
            'type' => fake()->randomElement(['owner', 'co-owner', 'stakeholder', 'validator']),
            'start_date' => $startDate->toDateString(),
            'end_date' => fake()->boolean(25) ? $startDate->addMonths(fake()->numberBetween(2, 10))->toDateString() : null,
            'notes' => fake()->sentence(14),
            'created_by' => User::query()->value('id') ?? User::factory(),
        ];
    }
}

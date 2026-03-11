<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\PlanAction;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Activity>
 */
class ActivityFactory extends Factory
{
    protected $model = Activity::class;

    public function definition(): array
    {
        $start = Carbon::instance(fake()->dateTimeBetween('-1 months', '+2 months'));
        $endBoundary = $start->copy()->addMonths(4);

        return [
            'action_id' => PlanAction::query()->value('id') ?? PlanAction::factory(),
            'title' => 'Activite '.fake()->sentence(4),
            'code' => 'ATV-'.strtoupper(fake()->unique()->bothify('??###')),
            'description' => fake()->paragraph(),
            'start_date' => $start->format('Y-m-d'),
            'end_date' => fake()->dateTimeBetween($start, $endBoundary)->format('Y-m-d'),
            'budget' => fake()->randomFloat(2, 10000, 500000),
            'status' => fake()->randomElement(['draft', 'active', 'completed', 'blocked']),
            'progress_rate' => fake()->randomFloat(2, 0, 100),
            'direction_id' => null,
        ];
    }
}

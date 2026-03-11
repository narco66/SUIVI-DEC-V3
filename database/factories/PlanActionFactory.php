<?php

namespace Database\Factories;

use App\Models\PlanAction;
use App\Models\StrategicAxis;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PlanAction>
 */
class PlanActionFactory extends Factory
{
    protected $model = PlanAction::class;

    public function definition(): array
    {
        $start = Carbon::instance(fake()->dateTimeBetween('-2 months', '+2 months'));
        $endBoundary = $start->copy()->addMonths(6);

        return [
            'axis_id' => StrategicAxis::query()->value('id') ?? StrategicAxis::factory(),
            'title' => 'Action '.fake()->sentence(4),
            'code' => 'ACT-'.strtoupper(fake()->unique()->bothify('??###')),
            'description' => fake()->paragraph(),
            'start_date' => $start->format('Y-m-d'),
            'end_date' => fake()->dateTimeBetween($start, $endBoundary)->format('Y-m-d'),
            'priority' => fake()->numberBetween(1, 5),
            'status' => fake()->randomElement(['draft', 'active', 'completed', 'blocked']),
            'progress_rate' => fake()->randomFloat(2, 0, 100),
        ];
    }
}

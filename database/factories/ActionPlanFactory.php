<?php

namespace Database\Factories;

use App\Models\ActionPlan;
use App\Models\Decision;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ActionPlan>
 */
class ActionPlanFactory extends Factory
{
    protected $model = ActionPlan::class;

    public function definition(): array
    {
        $start = Carbon::instance(fake()->dateTimeBetween('-2 months', '+1 month'));
        $endBoundary = $start->copy()->addMonths(10);

        return [
            'decision_id' => Decision::query()->value('id') ?? Decision::factory(),
            'title' => 'Plan '.fake()->sentence(4),
            'description' => fake()->paragraph(),
            'start_date' => $start->format('Y-m-d'),
            'end_date' => fake()->dateTimeBetween($start, $endBoundary)->format('Y-m-d'),
            'status' => fake()->randomElement(['draft', 'active', 'completed']),
        ];
    }
}

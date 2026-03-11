<?php

namespace Database\Factories;

use App\Models\ActionPlan;
use App\Models\StrategicAxis;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StrategicAxis>
 */
class StrategicAxisFactory extends Factory
{
    protected $model = StrategicAxis::class;

    public function definition(): array
    {
        return [
            'action_plan_id' => ActionPlan::query()->value('id') ?? ActionPlan::factory(),
            'title' => 'Axe '.fake()->sentence(3),
            'code' => 'AXE-'.strtoupper(fake()->unique()->bothify('??###')),
            'order' => fake()->numberBetween(1, 9),
            'description' => fake()->sentence(10),
        ];
    }
}

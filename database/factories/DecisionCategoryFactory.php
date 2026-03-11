<?php

namespace Database\Factories;

use App\Models\DecisionCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DecisionCategory>
 */
class DecisionCategoryFactory extends Factory
{
    protected $model = DecisionCategory::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Politique', 'Technique', 'Administrative', 'Financiere']),
            'code' => strtoupper(fake()->unique()->lexify('???')),
            'description' => fake()->sentence(),
        ];
    }
}

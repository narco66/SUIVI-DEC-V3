<?php

namespace Database\Factories;

use App\Models\DecisionType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DecisionType>
 */
class DecisionTypeFactory extends Factory
{
    protected $model = DecisionType::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Decision', 'Reglement', 'Directive', 'Resolution']),
            'code' => strtoupper(fake()->unique()->lexify('???')),
            'description' => fake()->sentence(),
        ];
    }
}

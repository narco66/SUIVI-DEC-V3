<?php

namespace Database\Factories;

use App\Models\Organ;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Organ>
 */
class OrganFactory extends Factory
{
    protected $model = Organ::class;

    public function definition(): array
    {
        return [
            'name' => 'Organe '.fake()->unique()->word(),
            'code' => 'ORG-'.strtoupper(fake()->unique()->bothify('??###')),
            'level' => fake()->randomElement(['Strategique', 'Deliberant', 'Technique']),
            'parent_id' => null,
        ];
    }
}

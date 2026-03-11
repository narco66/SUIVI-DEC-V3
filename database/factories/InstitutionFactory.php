<?php

namespace Database\Factories;

use App\Models\Country;
use App\Models\Institution;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Institution>
 */
class InstitutionFactory extends Factory
{
    protected $model = Institution::class;

    public function definition(): array
    {
        return [
            'name' => 'Institution '.fake()->unique()->company(),
            'code' => 'INS-'.strtoupper(fake()->unique()->bothify('??###')),
            'type' => fake()->randomElement(['Commission', 'Ministere', 'Agence']),
            'country_id' => Country::query()->value('id') ?? Country::factory(),
        ];
    }
}

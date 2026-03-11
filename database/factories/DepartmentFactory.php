<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Institution;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Department>
 */
class DepartmentFactory extends Factory
{
    protected $model = Department::class;

    public function definition(): array
    {
        $names = [
            'Integration economique regionale',
            'Paix et securite',
            'Infrastructures et connectivite',
            'Developpement humain et social',
            'Affaires juridiques et gouvernance',
            'Finances, administration et patrimoine',
        ];

        $name = fake()->randomElement($names);

        return [
            'institution_id' => Institution::query()->value('id') ?? Institution::factory(),
            'name' => $name,
            'code' => 'DEP-'.strtoupper(fake()->unique()->bothify('??##')),
            'type' => fake()->randomElement(['technique', 'appui', 'pilotage']),
            'commissaire_id' => null,
        ];
    }
}

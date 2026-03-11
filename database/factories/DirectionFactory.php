<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Direction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Direction>
 */
class DirectionFactory extends Factory
{
    protected $model = Direction::class;

    public function definition(): array
    {
        $labels = [
            'Direction de la planification',
            'Direction du suivi-evaluation',
            'Direction de la cooperation regionale',
            'Direction des programmes sectoriels',
            'Direction des affaires juridiques',
            'Direction des systemes d information',
        ];

        $name = fake()->randomElement($labels);

        return [
            'department_id' => Department::query()->value('id') ?? DepartmentFactory::new(),
            'name' => $name,
            'code' => 'DIR-'.strtoupper(fake()->unique()->bothify('??##')),
            'director_id' => null,
        ];
    }
}

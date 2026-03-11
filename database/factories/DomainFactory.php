<?php

namespace Database\Factories;

use App\Models\Domain;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Domain>
 */
class DomainFactory extends Factory
{
    protected $model = Domain::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'Integration economique',
                'Securite regionale',
                'Sante publique',
                'Gouvernance institutionnelle',
                'Infrastructures regionales',
                'Transition numerique',
            ]),
            'code' => strtoupper(fake()->unique()->bothify('DOM##')),
            'description' => fake()->sentence(10),
            'parent_id' => null,
        ];
    }
}

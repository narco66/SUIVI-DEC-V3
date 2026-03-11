<?php

namespace Database\Factories;

use App\Models\ValidationWorkflow;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ValidationWorkflow>
 */
class ValidationWorkflowFactory extends Factory
{
    protected $model = ValidationWorkflow::class;

    public function definition(): array
    {
        return [
            'code' => 'WF-'.strtoupper(fake()->unique()->bothify('??###')),
            'name' => 'Circuit '.fake()->sentence(3),
            'description' => fake()->sentence(10),
            'is_active' => true,
        ];
    }
}

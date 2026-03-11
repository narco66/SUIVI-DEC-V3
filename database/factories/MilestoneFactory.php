<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\Milestone;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Milestone>
 */
class MilestoneFactory extends Factory
{
    protected $model = Milestone::class;

    public function definition(): array
    {
        $expectedDate = CarbonImmutable::instance(fake()->dateTimeBetween('-4 months', '+8 months'));
        $status = fake()->randomElement(['pending', 'achieved', 'late', 'cancelled']);

        return [
            'activity_id' => Activity::query()->value('id') ?? Activity::factory(),
            'title' => fake()->randomElement([
                'Validation de la feuille de route',
                'Atelier regional de coordination',
                'Transmission du rapport intermediaire',
                'Evaluation technique conjointe',
                'Revue de performance trimestrielle',
            ]),
            'expected_date' => $expectedDate->toDateString(),
            'achieved_date' => $status === 'achieved'
                ? $expectedDate->subDays(fake()->numberBetween(0, 20))->toDateString()
                : null,
            'status' => $status,
        ];
    }
}

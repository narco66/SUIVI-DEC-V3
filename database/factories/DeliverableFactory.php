<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\Deliverable;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Deliverable>
 */
class DeliverableFactory extends Factory
{
    protected $model = Deliverable::class;

    public function definition(): array
    {
        $expectedDate = CarbonImmutable::instance(fake()->dateTimeBetween('-3 months', '+10 months'));

        return [
            'activity_id' => Activity::query()->value('id') ?? Activity::factory(),
            'title' => fake()->randomElement([
                'Rapport de mise en oeuvre consolide',
                'Fiche de suivi harmonisee',
                'Protocole de cooperation technique',
                'Plan de communication institutionnelle',
                'Tableau de bord trimestriel valide',
            ]),
            'description' => fake()->sentence(18),
            'expected_date' => $expectedDate->toDateString(),
            'status' => fake()->randomElement(['pending', 'submitted', 'validated', 'rejected']),
        ];
    }
}

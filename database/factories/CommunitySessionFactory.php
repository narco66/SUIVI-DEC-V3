<?php

namespace Database\Factories;

use App\Models\CommunitySession;
use App\Models\Organ;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CommunitySession>
 */
class CommunitySessionFactory extends Factory
{
    protected $model = CommunitySession::class;

    public function definition(): array
    {
        $start = Carbon::instance(fake()->dateTimeBetween('-6 months', '+2 months'));
        $endBoundary = $start->copy()->addDays(15);

        return [
            'organ_id' => Organ::query()->value('id') ?? Organ::factory(),
            'code' => 'SES-'.strtoupper(fake()->unique()->bothify('##??##')),
            'type' => fake()->randomElement(['Ordinaire', 'Extraordinaire']),
            'title' => 'Session '.fake()->sentence(4),
            'date_start' => $start->format('Y-m-d'),
            'date_end' => fake()->boolean(70) ? fake()->dateTimeBetween($start, $endBoundary)->format('Y-m-d') : null,
            'location' => fake()->city(),
            'status' => fake()->randomElement(['draft', 'planned', 'held', 'closed']),
            'agenda' => fake()->sentence(10),
            'notes' => fake()->optional()->paragraph(),
            'minutes_document_path' => null,
            'created_by' => User::query()->value('id') ?? User::factory(),
        ];
    }
}

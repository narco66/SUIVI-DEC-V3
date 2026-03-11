<?php

namespace Database\Factories;

use App\Models\CommunitySession;
use App\Models\Decision;
use App\Models\DecisionCategory;
use App\Models\DecisionType;
use App\Models\Domain;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Decision>
 */
class DecisionFactory extends Factory
{
    protected $model = Decision::class;

    public function definition(): array
    {
        $type = DecisionType::query()->firstOrCreate(
            ['code' => 'DEC'],
            ['name' => 'Decision']
        );
        $category = DecisionCategory::query()->firstOrCreate(
            ['code' => 'TEC'],
            ['name' => 'Technique']
        );
        $domain = Domain::query()->firstOrCreate(
            ['code' => 'ECO'],
            ['name' => 'Integration economique']
        );

        return [
            'session_id' => CommunitySession::query()->value('id') ?? CommunitySession::factory(),
            'code' => 'DEC-'.fake()->unique()->numerify('####-##'),
            'title' => 'Decision '.fake()->sentence(5),
            'summary' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'legal_basis' => 'Traite revise CEEAC',
            'type_id' => $type->id,
            'category_id' => $category->id,
            'priority' => fake()->numberBetween(1, 5),
            'domain_id' => $domain->id,
            'status' => fake()->randomElement(['draft', 'active', 'in_progress', 'validated']),
            'date_adoption' => fake()->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
            'date_echeance' => fake()->dateTimeBetween('now', '+1 year')->format('Y-m-d'),
            'institution_id' => Institution::query()->value('id') ?? Institution::factory(),
            'progress_rate' => fake()->randomFloat(2, 0, 100),
            'created_by' => User::query()->value('id') ?? User::factory(),
        ];
    }
}

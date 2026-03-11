<?php

namespace Database\Factories;

use App\Models\AuditLog;
use App\Models\Decision;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<AuditLog>
 */
class AuditLogFactory extends Factory
{
    protected $model = AuditLog::class;

    public function definition(): array
    {
        return [
            'user_id' => User::query()->value('id') ?? User::factory(),
            'action' => fake()->randomElement([
                'created',
                'updated',
                'deleted',
                'validation.approved',
                'validation.rejected',
                'report.exported',
                'settings.updated',
            ]),
            'auditable_type' => Decision::class,
            'auditable_id' => Decision::query()->value('id'),
            'old_values' => fake()->boolean(50) ? ['status' => 'draft'] : null,
            'new_values' => ['status' => fake()->randomElement(['active', 'in_progress', 'validated', 'closed'])],
            'metadata' => ['module' => fake()->randomElement(['decisions', 'planning', 'validations', 'documents'])],
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
            'url' => fake()->randomElement([
                '/admin/decisions',
                '/admin/plans',
                '/admin/validations',
                '/admin/reports',
            ]),
            'method' => fake()->randomElement(['POST', 'PUT', 'PATCH', 'DELETE']),
            'request_id' => (string) Str::uuid(),
            'created_at' => CarbonImmutable::instance(fake()->dateTimeBetween('-8 months', 'now')),
        ];
    }
}

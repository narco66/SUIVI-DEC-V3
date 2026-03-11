<?php

namespace Database\Factories;

use App\Models\NotificationPreference;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<NotificationPreference>
 */
class NotificationPreferenceFactory extends Factory
{
    protected $model = NotificationPreference::class;

    public function definition(): array
    {
        return [
            'user_id' => User::query()->value('id') ?? User::factory(),
            'validation_submitted_database' => true,
            'validation_submitted_mail' => fake()->boolean(30),
            'validation_final_database' => true,
            'validation_final_mail' => fake()->boolean(30),
            'operational_alert_database' => true,
            'operational_alert_mail' => fake()->boolean(25),
            'decision_update_database' => true,
            'decision_update_mail' => fake()->boolean(20),
            'system_database' => true,
            'system_mail' => fake()->boolean(10),
        ];
    }
}

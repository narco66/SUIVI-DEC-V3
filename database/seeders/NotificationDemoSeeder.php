<?php

namespace Database\Seeders;

use App\Models\Decision;
use App\Models\OperationalUpdate;
use App\Models\User;
use App\Models\ValidationRequest;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NotificationDemoSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::query()->get();
        $decisions = Decision::query()->inRandomOrder()->limit(80)->get();
        $updates = OperationalUpdate::query()->inRandomOrder()->limit(200)->get();
        $validationRequests = ValidationRequest::query()->inRandomOrder()->limit(160)->get();

        if ($users->isEmpty()) {
            return;
        }

        $rows = [];
        foreach ($users as $user) {
            $notificationsPerUser = fake()->numberBetween(12, 32);
            for ($i = 0; $i < $notificationsPerUser; $i++) {
                $profile = fake()->randomElement([
                    'validation_submitted',
                    'validation_final',
                    'operational_alert',
                    'decision_update',
                    'system',
                ]);

                $createdAt = now()->subDays(fake()->numberBetween(0, 180))->subMinutes(fake()->numberBetween(0, 1430));

                $payload = match ($profile) {
                    'validation_submitted', 'validation_final' => [
                        'event_type' => $profile,
                        'validation_request_id' => $validationRequests->isNotEmpty() ? $validationRequests->random()->id : null,
                        'status' => fake()->randomElement(['submitted', 'approved', 'rejected']),
                        'message' => $profile === 'validation_submitted'
                            ? 'Une demande de validation est soumise a votre niveau.'
                            : 'Une demande de validation a ete finalisee.',
                    ],
                    'operational_alert' => [
                        'event_type' => 'operational_alert',
                        'operational_update_id' => $updates->isNotEmpty() ? $updates->random()->id : null,
                        'status' => fake()->randomElement(['at_risk', 'blocked', 'in_progress']),
                        'progress_rate' => fake()->randomFloat(2, 10, 85),
                        'message' => 'Alerte sur suivi operationnel necessitant attention.',
                    ],
                    'decision_update' => [
                        'event_type' => 'decision_update',
                        'decision_id' => $decisions->isNotEmpty() ? $decisions->random()->id : null,
                        'status' => fake()->randomElement(['active', 'in_progress', 'validated', 'closed']),
                        'message' => 'Mise a jour enregistree sur une decision communautaire.',
                    ],
                    default => [
                        'event_type' => 'system',
                        'message' => fake()->randomElement([
                            'Maintenance planifiee de la plateforme ce week-end.',
                            'Mise a jour des parametres de securite appliquee.',
                            'Nouveau modele de rapport disponible.',
                        ]),
                    ],
                };

                $rows[] = [
                    'id' => (string) Str::uuid(),
                    'type' => $this->notificationType($profile),
                    'notifiable_type' => User::class,
                    'notifiable_id' => $user->id,
                    'data' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    'read_at' => fake()->boolean(68) ? $createdAt->addHours(fake()->numberBetween(1, 72)) : null,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ];
            }
        }

        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('notifications')->insert($chunk);
        }
    }

    private function notificationType(string $eventType): string
    {
        return match ($eventType) {
            'operational_alert' => \App\Notifications\OperationalUpdateAlertNotification::class,
            'validation_submitted', 'validation_final' => \App\Notifications\ValidationWorkflowNotification::class,
            default => 'App\\Notifications\\SystemNotification',
        };
    }
}

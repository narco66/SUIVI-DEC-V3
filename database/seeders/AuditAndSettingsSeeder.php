<?php

namespace Database\Seeders;

use App\Models\ActionPlan;
use App\Models\Activity;
use App\Models\Decision;
use App\Models\Document;
use App\Models\OperationalUpdate;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\ValidationRequest;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AuditAndSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSystemSettings();
        $this->seedAuditLogs();
    }

    private function seedSystemSettings(): void
    {
        $settings = [
            [
                'key' => 'platform.identity',
                'value' => ['name' => 'SUIVI-DEC', 'institution' => 'Commission CEEAC', 'locale' => 'fr'],
                'is_encrypted' => false,
                'description' => 'Identite institutionnelle de la plateforme',
            ],
            [
                'key' => 'security.password_policy',
                'value' => ['min_length' => 12, 'mixed_case' => true, 'symbols' => true, 'rotation_days' => 90],
                'is_encrypted' => false,
                'description' => 'Politique de robustesse des mots de passe',
            ],
            [
                'key' => 'security.mfa',
                'value' => ['enabled' => false, 'enforcement_scope' => 'administrateurs'],
                'is_encrypted' => false,
                'description' => 'Parametrage MFA (phase pilote)',
            ],
            [
                'key' => 'reporting.defaults',
                'value' => ['timezone' => 'Africa/Libreville', 'currency' => 'XAF', 'period' => 'trimestriel'],
                'is_encrypted' => false,
                'description' => 'Configuration par defaut du reporting',
            ],
            [
                'key' => 'mail.smtp',
                'value' => ['host' => 'smtp.demo.ceeac.int', 'port' => 587, 'username' => 'noreply@ceeac.int'],
                'is_encrypted' => true,
                'description' => 'Parametres SMTP de demonstration',
            ],
            [
                'key' => 'notifications.thresholds',
                'value' => ['deadline_warning_days' => 15, 'critical_delay_days' => 30],
                'is_encrypted' => false,
                'description' => 'Seuils d alertes et relances automatiques',
            ],
        ];

        foreach ($settings as $setting) {
            SystemSetting::query()->updateOrCreate(
                ['key' => $setting['key']],
                [
                    'value' => $setting['value'],
                    'is_encrypted' => $setting['is_encrypted'],
                    'description' => $setting['description'],
                ]
            );
        }
    }

    private function seedAuditLogs(): void
    {
        $users = User::query()->pluck('id');
        $decisions = Decision::query()->pluck('id');
        $plans = ActionPlan::query()->pluck('id');
        $activities = Activity::query()->pluck('id');
        $updates = OperationalUpdate::query()->pluck('id');
        $validations = ValidationRequest::query()->pluck('id');
        $documents = Document::query()->pluck('id');

        $targetAuditable = [
            ['type' => Decision::class, 'ids' => $decisions],
            ['type' => ActionPlan::class, 'ids' => $plans],
            ['type' => Activity::class, 'ids' => $activities],
            ['type' => OperationalUpdate::class, 'ids' => $updates],
            ['type' => ValidationRequest::class, 'ids' => $validations],
            ['type' => Document::class, 'ids' => $documents],
        ];

        $actions = [
            'created',
            'updated',
            'deleted',
            'validation.submitted',
            'validation.approved',
            'validation.rejected',
            'report.exported',
            'users.updated',
            'settings.updated',
            'documents.archived',
        ];

        $methods = ['POST', 'PUT', 'PATCH', 'DELETE'];
        $urls = [
            '/admin/decisions',
            '/admin/action-plans',
            '/admin/activities',
            '/admin/operational-updates',
            '/admin/validations',
            '/admin/documents',
            '/admin/reporting',
            '/admin/system-settings',
        ];

        $rows = [];
        $volume = 1200;
        for ($i = 0; $i < $volume; $i++) {
            $target = $targetAuditable[array_rand($targetAuditable)];
            $auditableId = $target['ids']->isNotEmpty() ? $target['ids']->random() : null;
            $action = $actions[array_rand($actions)];
            $createdAt = now()->subDays(fake()->numberBetween(0, 365))->subMinutes(fake()->numberBetween(0, 1300));

            $rows[] = [
                'user_id' => $users->isNotEmpty() ? $users->random() : null,
                'action' => $action,
                'auditable_type' => $auditableId ? $target['type'] : null,
                'auditable_id' => $auditableId,
                'old_values' => json_encode(fake()->boolean(55) ? ['status' => fake()->randomElement(['draft', 'active', 'submitted'])] : null),
                'new_values' => json_encode(['status' => fake()->randomElement(['active', 'in_progress', 'approved', 'closed'])]),
                'metadata' => json_encode([
                    'module' => fake()->randomElement(['decisions', 'planification', 'suivi_operationnel', 'validation', 'documents', 'administration']),
                    'context' => fake()->randomElement(['action_manuelle', 'tache_planifiee', 'mise_a_jour_masse']),
                ]),
                'ip_address' => fake()->ipv4(),
                'user_agent' => fake()->userAgent(),
                'url' => $urls[array_rand($urls)],
                'method' => $methods[array_rand($methods)],
                'request_id' => (string) Str::uuid(),
                'created_at' => $createdAt,
            ];
        }

        foreach (array_chunk($rows, 400) as $chunk) {
            DB::table('audit_logs')->insert($chunk);
        }
    }
}

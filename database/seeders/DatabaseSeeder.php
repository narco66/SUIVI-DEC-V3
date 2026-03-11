<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\NotificationPreference;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if ((bool) env('APP_DEMO_DATA', true)) {
            $this->call(DemoDataSeeder::class);
        } else {
            $this->call([
                RbacSeeder::class,
                ReferentialSeeder::class,
                DecisionReferentialSeeder::class,
                ValidationWorkflowSeeder::class,
            ]);
        }

        $superAdmin = User::query()->firstOrCreate(
            ['email' => 'admin@ceeac.int'],
            [
                'name' => 'Super Administrateur',
                'password' => 'Acces@CEEAC2026',
                'code' => 'USR-ADMIN-001',
                'is_active' => true,
                'email_verified_at' => now(),
                'password_changed_at' => now(),
                'must_change_password' => false,
            ]
        );

        $superAdmin->assignRole('super-admin');

        NotificationPreference::query()->firstOrCreate(
            ['user_id' => $superAdmin->id],
            [
                'validation_submitted_database' => true,
                'validation_submitted_mail' => true,
                'validation_final_database' => true,
                'validation_final_mail' => true,
                'operational_alert_database' => true,
                'operational_alert_mail' => true,
                'decision_update_database' => true,
                'decision_update_mail' => true,
                'system_database' => true,
                'system_mail' => true,
            ]
        );
    }
}

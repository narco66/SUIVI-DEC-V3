<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        Model::withoutEvents(function (): void {
            $this->call([
                RbacSeeder::class,
                ReferentialSeeder::class,
                DecisionReferentialSeeder::class,
                ValidationWorkflowSeeder::class,
                UserDirectorySeeder::class,
                SessionDecisionSeeder::class,
                PlanningSeeder::class,
                AssignmentAndOperationalSeeder::class,
                ValidationDemoSeeder::class,
                DocumentDemoSeeder::class,
                NotificationDemoSeeder::class,
            ]);
        });

        $this->call(AuditAndSettingsSeeder::class);
    }
}

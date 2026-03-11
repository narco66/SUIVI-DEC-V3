<?php

namespace Tests\Feature\Admin;

use App\Jobs\DispatchOperationalUpdateAlertJob;
use App\Models\OperationalUpdate;
use App\Models\PlanAction;
use App\Models\User;
use App\Notifications\OperationalUpdateAlertNotification;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class OperationalAlertDispatchJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_dispatch_job_notifies_commissioners_and_reporter_for_critical_status(): void
    {
        Notification::fake();
        $this->seed(RbacSeeder::class);

        $reporter = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $reporter->assignRole('administrateur-metier');

        $commissaire = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $commissaire->assignRole('commissaire');

        $action = PlanAction::factory()->create();

        $update = OperationalUpdate::factory()->create([
            'trackable_type' => $action->getMorphClass(),
            'trackable_id' => $action->id,
            'reported_by' => $reporter->id,
            'status' => 'blocked',
        ]);

        (new DispatchOperationalUpdateAlertJob($update->id))->handle(app(\App\Services\Notifications\NotificationDispatcher::class));

        Notification::assertSentTo($reporter, OperationalUpdateAlertNotification::class);
        Notification::assertSentTo($commissaire, OperationalUpdateAlertNotification::class);
    }
}

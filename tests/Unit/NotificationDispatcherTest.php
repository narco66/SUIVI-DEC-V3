<?php

namespace Tests\Unit;

use App\Models\NotificationPreference;
use App\Models\User;
use App\Services\Notifications\NotificationDispatcher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationDispatcherTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_resolves_default_channels_when_no_preference_exists(): void
    {
        $user = User::factory()->create();

        $channels = app(NotificationDispatcher::class)->resolveChannels($user, 'validation_submitted');

        $this->assertSame(['database'], $channels);
        $this->assertDatabaseHas('notification_preferences', ['user_id' => $user->id]);
    }

    public function test_it_resolves_configured_channels_from_preferences(): void
    {
        $user = User::factory()->create();
        NotificationPreference::query()->create([
            'user_id' => $user->id,
            'validation_submitted_database' => true,
            'validation_submitted_mail' => true,
            'validation_final_database' => false,
            'validation_final_mail' => false,
            'operational_alert_database' => true,
            'operational_alert_mail' => false,
            'decision_update_database' => true,
            'decision_update_mail' => false,
            'system_database' => true,
            'system_mail' => false,
        ]);

        $channels = app(NotificationDispatcher::class)->resolveChannels($user, 'validation_submitted');
        $this->assertSame(['database', 'mail'], $channels);
    }
}

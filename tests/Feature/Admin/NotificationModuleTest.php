<?php

namespace Tests\Feature\Admin;

use App\Jobs\DispatchOperationalUpdateAlertJob;
use App\Models\ActionPlan;
use App\Models\CommunitySession;
use App\Models\Decision;
use App\Models\DecisionCategory;
use App\Models\DecisionType;
use App\Models\Domain;
use App\Models\Organ;
use App\Models\PlanAction;
use App\Models\StrategicAxis;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Bus;
use Tests\TestCase;

class NotificationModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_with_notification_read_permission_can_open_notification_center_and_mark_read(): void
    {
        $this->seed(RbacSeeder::class);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $user->assignRole('presidence');

        $user->notify(new class extends Notification {
            public function via(object $notifiable): array
            {
                return ['database'];
            }

            public function toArray(object $notifiable): array
            {
                return [
                    'event_type' => 'system',
                    'message' => 'Notification de test',
                ];
            }
        });

        $index = $this->actingAs($user)->get(route('admin.notifications.index'));
        $index->assertOk()->assertSeeText('Notification de test');

        $notificationId = $user->notifications()->firstOrFail()->id;
        $read = $this->actingAs($user)->patch(route('admin.notifications.read', $notificationId));
        $read->assertRedirect(route('admin.notifications.index'));

        $this->assertNotNull($user->notifications()->firstOrFail()->read_at);
    }

    public function test_user_with_notification_manage_permission_can_update_preferences(): void
    {
        $this->seed(RbacSeeder::class);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $user->assignRole('administrateur-metier');

        $edit = $this->actingAs($user)->get(route('admin.notifications.preferences.edit'));
        $edit->assertOk();

        $update = $this->actingAs($user)->put(route('admin.notifications.preferences.update'), [
            'validation_submitted_database' => 1,
            'validation_submitted_mail' => 1,
            'validation_final_database' => 1,
            'validation_final_mail' => 0,
            'operational_alert_database' => 1,
            'operational_alert_mail' => 0,
            'decision_update_database' => 0,
            'decision_update_mail' => 0,
            'system_database' => 1,
            'system_mail' => 0,
        ]);

        $update->assertRedirect(route('admin.notifications.preferences.edit'));
        $this->assertDatabaseHas('notification_preferences', [
            'user_id' => $user->id,
            'validation_submitted_mail' => true,
            'decision_update_database' => false,
        ]);
    }

    public function test_critical_operational_update_dispatches_alert_job(): void
    {
        Bus::fake();
        $this->seed(RbacSeeder::class);

        $admin = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $admin->assignRole('administrateur-metier');

        $action = $this->createAction($admin);

        $response = $this->actingAs($admin)->post(route('admin.operational-updates.store'), [
            'trackable_type' => 'action',
            'trackable_id' => $action->id,
            'report_date' => '2026-04-07',
            'status' => 'blocked',
            'progress_rate' => 55,
        ]);

        $response->assertRedirect(route('admin.operational-updates.index'));
        Bus::assertDispatched(DispatchOperationalUpdateAlertJob::class);
    }

    private function createAction(User $author): PlanAction
    {
        $organ = Organ::query()->create([
            'name' => 'Organe Notification',
            'code' => 'ORG-NOTIF',
            'level' => 'Technique',
        ]);

        $session = CommunitySession::query()->create([
            'organ_id' => $organ->id,
            'code' => 'SES-NOTIF-001',
            'type' => 'Ordinaire',
            'title' => 'Session notification',
            'date_start' => '2026-03-16',
            'status' => 'held',
            'created_by' => $author->id,
        ]);

        $type = DecisionType::query()->create([
            'name' => 'Decision',
            'code' => 'DEC-NOTIF-TYPE',
        ]);

        $category = DecisionCategory::query()->create([
            'name' => 'Categorie',
            'code' => 'CAT-NOTIF',
        ]);

        $domain = Domain::query()->create([
            'name' => 'Domaine',
            'code' => 'DOM-NOTIF',
        ]);

        $decision = Decision::query()->create([
            'session_id' => $session->id,
            'code' => 'DEC-NOTIF-001',
            'title' => 'Decision notification',
            'type_id' => $type->id,
            'category_id' => $category->id,
            'domain_id' => $domain->id,
            'status' => 'active',
            'created_by' => $author->id,
        ]);

        $plan = ActionPlan::query()->create([
            'decision_id' => $decision->id,
            'title' => 'Plan notification',
            'status' => 'active',
        ]);

        $axis = StrategicAxis::query()->create([
            'action_plan_id' => $plan->id,
            'title' => 'Axe notification',
            'code' => 'AXE-NOTIF-001',
            'order' => 1,
        ]);

        return PlanAction::query()->create([
            'axis_id' => $axis->id,
            'title' => 'Action notification',
            'code' => 'ACT-NOTIF-001',
            'status' => 'active',
            'priority' => 1,
            'progress_rate' => 20,
        ]);
    }
}

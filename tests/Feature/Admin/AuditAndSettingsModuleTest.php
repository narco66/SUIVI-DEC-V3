<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditAndSettingsModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_without_audit_permission_cannot_access_audit_page(): void
    {
        $this->seed(RbacSeeder::class);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('admin.audit.index'));
        $response->assertForbidden();
    }

    public function test_audit_reader_can_access_audit_page_and_export_csv_if_allowed(): void
    {
        $this->seed(RbacSeeder::class);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $user->assignRole('lecteur-audit');

        $index = $this->actingAs($user)->get(route('admin.audit.index'));
        $index->assertOk()->assertSeeText('Journal d');

        $export = $this->actingAs($user)->get(route('admin.audit.export.csv'));
        $export->assertOk();
        $export->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_settings_manager_can_crud_settings(): void
    {
        $this->seed(RbacSeeder::class);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $user->assignRole('super-admin');

        $create = $this->actingAs($user)->post(route('admin.settings.store'), [
            'key' => 'system.timezone',
            'value' => 'Africa/Libreville',
            'type' => 'string',
            'description' => 'Fuseau horaire par defaut',
            'is_encrypted' => 0,
        ]);
        $create->assertRedirect(route('admin.settings.index'));
        $this->assertDatabaseHas('system_settings', ['key' => 'system.timezone']);

        $settingId = \App\Models\SystemSetting::query()->where('key', 'system.timezone')->value('id');

        $update = $this->actingAs($user)->put(route('admin.settings.update', $settingId), [
            'key' => 'system.timezone',
            'value' => 'UTC',
            'type' => 'string',
            'description' => 'Fuseau horaire maj',
            'is_encrypted' => 0,
        ]);
        $update->assertRedirect(route('admin.settings.index'));

        $delete = $this->actingAs($user)->delete(route('admin.settings.destroy', $settingId));
        $delete->assertRedirect(route('admin.settings.index'));
        $this->assertDatabaseMissing('system_settings', ['id' => $settingId]);
    }
}

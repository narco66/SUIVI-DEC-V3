<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RolePermissionManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_admin_page_requires_roles_manage_permission(): void
    {
        $this->seed(RbacSeeder::class);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $user->assignRole('commissaire');

        $response = $this->actingAs($user)->get(route('admin.roles.index'));
        $response->assertForbidden();
    }

    public function test_super_admin_can_update_role_permissions(): void
    {
        $this->seed(RbacSeeder::class);

        $admin = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $admin->assignRole('super-admin');
        $role = Role::query()->where('name', 'commissaire')->firstOrFail();

        $response = $this->actingAs($admin)->put(route('admin.roles.update', ['role' => $role]), [
            'permissions' => ['dashboard.view.operational', 'report.generate'],
        ]);

        $response->assertRedirect(route('admin.roles.index'));
        $permission = Permission::query()->where('name', 'dashboard.view.operational')->firstOrFail();

        $this->assertDatabaseHas('role_has_permissions', [
            'role_id' => $role->id,
            'permission_id' => $permission->id,
        ]);
    }
}

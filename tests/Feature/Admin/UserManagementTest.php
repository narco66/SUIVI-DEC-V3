<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_privileged_user_cannot_access_users_admin(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('admin.users.index'));

        $response->assertForbidden();
    }

    public function test_super_admin_can_access_users_admin(): void
    {
        $this->seed(RbacSeeder::class);

        $admin = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $admin->assignRole('super-admin');

        $response = $this->actingAs($admin)->get(route('admin.users.index'));

        $response->assertOk();
        $response->assertSee('Gestion des comptes institutionnels');
    }

    public function test_super_admin_can_create_user_with_role(): void
    {
        $this->seed(RbacSeeder::class);

        $admin = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $admin->assignRole('super-admin');

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Nouveau Responsable',
            'email' => 'responsable@example.com',
            'phone' => '+24100000000',
            'password' => 'Password@1234',
            'password_confirmation' => 'Password@1234',
            'is_active' => '1',
            'must_change_password' => '1',
            'roles' => ['commissaire'],
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['email' => 'responsable@example.com']);

        $user = User::query()->where('email', 'responsable@example.com')->firstOrFail();
        $this->assertTrue($user->hasRole('commissaire'));
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_without_dashboard_permissions_cannot_access_dashboard(): void
    {
        $this->seed(RbacSeeder::class);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));
        $response->assertForbidden();
    }

    public function test_executive_user_can_view_executive_dashboard(): void
    {
        $this->seed(RbacSeeder::class);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $user->assignRole('presidence');

        $response = $this->actingAs($user)->get(route('dashboard'));
        $response->assertOk();
        $response->assertSeeText('Vue executive');
    }

    public function test_operational_user_can_view_operational_dashboard(): void
    {
        $this->seed(RbacSeeder::class);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $user->assignRole('administrateur-metier');

        $response = $this->actingAs($user)->get(route('dashboard'));
        $response->assertOk();
        $response->assertSeeText('Vue operationnelle');
    }
}

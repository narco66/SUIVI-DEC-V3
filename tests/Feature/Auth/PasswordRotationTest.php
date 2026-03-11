<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PasswordRotationTest extends TestCase
{
    use RefreshDatabase;

    public function test_expired_password_forces_user_to_rotation_screen(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now()->subDays(120),
            'must_change_password' => false,
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertRedirect(route('password.expired.edit'));
    }

    public function test_user_can_update_expired_password(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now()->subDays(120),
        ]);

        $response = $this->actingAs($user)->put(route('password.expired.update'), [
            'current_password' => 'password',
            'password' => 'NewPassword@123',
            'password_confirmation' => 'NewPassword@123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'must_change_password' => false,
        ]);
    }
}

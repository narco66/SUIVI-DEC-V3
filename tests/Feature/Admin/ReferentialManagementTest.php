<?php

namespace Tests\Feature\Admin;

use App\Models\Country;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReferentialManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_without_reference_permission_cannot_access_countries_page(): void
    {
        $this->seed(RbacSeeder::class);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $user->assignRole('commissaire');

        $response = $this->actingAs($user)->get(route('admin.countries.index'));
        $response->assertForbidden();
    }

    public function test_admin_can_create_country_and_institution(): void
    {
        $this->seed(RbacSeeder::class);

        $admin = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $admin->assignRole('administrateur-metier');

        $countryResponse = $this->actingAs($admin)->post(route('admin.countries.store'), [
            'name' => 'Testland',
            'code_iso' => 'TST',
            'region' => 'CEEAC',
        ]);

        $countryResponse->assertRedirect(route('admin.countries.index'));
        $this->assertDatabaseHas('countries', ['code_iso' => 'TST']);

        $country = Country::query()->where('code_iso', 'TST')->firstOrFail();

        $institutionResponse = $this->actingAs($admin)->post(route('admin.institutions.store'), [
            'name' => 'Institution Test',
            'code' => 'INST-TST',
            'type' => 'Technique',
            'country_id' => $country->id,
        ]);

        $institutionResponse->assertRedirect(route('admin.institutions.index'));
        $this->assertDatabaseHas('institutions', [
            'code' => 'INST-TST',
            'country_id' => $country->id,
        ]);
    }
}

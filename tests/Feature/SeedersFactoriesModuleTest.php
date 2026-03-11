<?php

namespace Tests\Feature;

use App\Models\ActionPlan;
use App\Models\CommunitySession;
use App\Models\Country;
use App\Models\Decision;
use App\Models\Document;
use App\Models\OperationalUpdate;
use App\Models\ValidationRequest;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeedersFactoriesModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_core_factories_can_create_coherent_records(): void
    {
        $country = Country::factory()->create();
        $session = CommunitySession::factory()->create();
        $decision = Decision::factory()->create(['session_id' => $session->id]);
        $plan = ActionPlan::factory()->create(['decision_id' => $decision->id]);
        $update = OperationalUpdate::factory()->create();
        $document = Document::factory()->create(['documentable_type' => Decision::class, 'documentable_id' => $decision->id]);
        $validation = ValidationRequest::factory()->create(['validatable_type' => Decision::class, 'validatable_id' => $decision->id]);

        $this->assertDatabaseHas('countries', ['id' => $country->id]);
        $this->assertDatabaseHas('sessions', ['id' => $session->id]);
        $this->assertDatabaseHas('decisions', ['id' => $decision->id]);
        $this->assertDatabaseHas('action_plans', ['id' => $plan->id]);
        $this->assertDatabaseHas('operational_updates', ['id' => $update->id]);
        $this->assertDatabaseHas('documents', ['id' => $document->id]);
        $this->assertDatabaseHas('validation_requests', ['id' => $validation->id]);
    }

    public function test_demo_data_seeder_populates_end_to_end_dataset(): void
    {
        $this->seed(DemoDataSeeder::class);

        $this->assertGreaterThan(0, CommunitySession::query()->count());
        $this->assertGreaterThan(0, Decision::query()->count());
        $this->assertGreaterThan(0, ActionPlan::query()->count());
        $this->assertGreaterThan(0, OperationalUpdate::query()->count());
        $this->assertGreaterThan(0, Document::query()->count());
        $this->assertGreaterThan(0, ValidationRequest::query()->count());
    }
}

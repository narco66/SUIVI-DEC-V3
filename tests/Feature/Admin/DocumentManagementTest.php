<?php

namespace Tests\Feature\Admin;

use App\Models\CommunitySession;
use App\Models\Decision;
use App\Models\DecisionCategory;
use App\Models\DecisionType;
use App\Models\Domain;
use App\Models\Document;
use App\Models\Organ;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_without_document_permissions_cannot_access_documents_admin(): void
    {
        $this->seed(RbacSeeder::class);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('admin.documents.index'));
        $response->assertForbidden();
    }

    public function test_admin_can_upload_document_on_decision(): void
    {
        Storage::fake('local');
        $this->seed(RbacSeeder::class);

        $admin = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $admin->assignRole('administrateur-metier');

        $decision = $this->createDecision($admin);

        $response = $this->actingAs($admin)->post(route('admin.documents.store'), [
            'documentable_type' => 'decision',
            'documentable_id' => $decision->id,
            'title' => 'PV de validation',
            'reference' => 'DOC-2026-001',
            'classification' => 'internal',
            'status' => 'active',
            'version' => 1,
            'description' => 'Proces-verbal officiel.',
            'file' => UploadedFile::fake()->create('pv-validation.pdf', 120, 'application/pdf'),
        ]);

        $response->assertRedirect(route('admin.documents.index'));
        $this->assertDatabaseHas('documents', [
            'title' => 'PV de validation',
            'documentable_type' => Decision::class,
            'documentable_id' => $decision->id,
            'uploaded_by' => $admin->id,
        ]);

        $document = Document::query()->firstOrFail();
        Storage::disk('local')->assertExists($document->storage_path);
    }

    public function test_reader_can_download_non_secret_document(): void
    {
        Storage::fake('local');
        $this->seed(RbacSeeder::class);

        $admin = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $admin->assignRole('administrateur-metier');

        $reader = User::factory()->create([
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);
        $reader->assignRole('presidence');

        $decision = $this->createDecision($admin);
        $file = UploadedFile::fake()->create('note.txt', 10, 'text/plain');
        $storedPath = $file->store('documents/2026/03', 'local');

        $document = Document::query()->create([
            'documentable_type' => $decision->getMorphClass(),
            'documentable_id' => $decision->id,
            'title' => 'Note operationnelle',
            'classification' => 'internal',
            'status' => 'active',
            'version' => 1,
            'original_name' => 'note.txt',
            'storage_path' => $storedPath,
            'mime_type' => 'text/plain',
            'size_bytes' => 1024,
            'checksum_sha256' => str_repeat('a', 64),
            'uploaded_by' => $admin->id,
        ]);

        $response = $this->actingAs($reader)->get(route('admin.documents.download', $document));
        $response->assertOk();
    }

    private function createDecision(User $author): Decision
    {
        $organ = Organ::query()->create([
            'name' => 'Organe Documents',
            'code' => 'ORG-DOC',
            'level' => 'Strategique',
        ]);

        $session = CommunitySession::query()->create([
            'organ_id' => $organ->id,
            'code' => 'SES-DOC-001',
            'type' => 'Ordinaire',
            'title' => 'Session documents',
            'date_start' => '2026-03-20',
            'status' => 'held',
            'created_by' => $author->id,
        ]);

        $type = DecisionType::query()->create([
            'name' => 'Decision',
            'code' => 'DEC-DOC-TYP',
        ]);

        $category = DecisionCategory::query()->create([
            'name' => 'Categorie Doc',
            'code' => 'CAT-DOC',
        ]);

        $domain = Domain::query()->create([
            'name' => 'Domaine Doc',
            'code' => 'DOM-DOC',
        ]);

        return Decision::query()->create([
            'session_id' => $session->id,
            'code' => 'DEC-DOC-001',
            'title' => 'Decision documentaire',
            'type_id' => $type->id,
            'category_id' => $category->id,
            'domain_id' => $domain->id,
            'status' => 'active',
            'created_by' => $author->id,
        ]);
    }
}

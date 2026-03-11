<?php

namespace Database\Seeders;

use App\Models\ActionPlan;
use App\Models\CommunitySession;
use App\Models\Decision;
use App\Models\Document;
use App\Models\OperationalUpdate;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DocumentDemoSeeder extends Seeder
{
    public function run(): void
    {
        $uploaders = User::query()->role(['administrateur-metier', 'responsable-operationnel', 'point-focal'])->get();
        $validators = User::query()->role(['validateur', 'commissaire', 'secretaire-general'])->get();

        $this->attachToSessions($uploaders, $validators);
        $this->attachToDecisions($uploaders, $validators);
        $this->attachToPlans($uploaders, $validators);
        $this->attachToOperationalUpdates($uploaders, $validators);
    }

    private function attachToSessions($uploaders, $validators): void
    {
        foreach (CommunitySession::query()->inRandomOrder()->limit(10)->get() as $session) {
            $count = fake()->numberBetween(1, 3);
            for ($i = 1; $i <= $count; $i++) {
                $this->createDocument(
                    documentableType: $session->getMorphClass(),
                    documentableId: $session->id,
                    title: fake()->randomElement([
                        'Proces-verbal de session',
                        'Compte rendu de travaux',
                        'Note de synthese des recommandations',
                    ]),
                    uploaderId: $uploaders->random()->id,
                    validatorId: fake()->boolean(65) ? $validators->random()->id : null
                );
            }
        }
    }

    private function attachToDecisions($uploaders, $validators): void
    {
        foreach (Decision::query()->inRandomOrder()->limit(70)->get() as $decision) {
            $count = fake()->numberBetween(2, 4);
            for ($i = 1; $i <= $count; $i++) {
                $this->createDocument(
                    documentableType: $decision->getMorphClass(),
                    documentableId: $decision->id,
                    title: fake()->randomElement([
                        'Fiche de decision communautaire',
                        'Note de cadrage de mise en oeuvre',
                        'Rapport d execution trimestriel',
                        'Tableau de mise en oeuvre sectorielle',
                    ]),
                    uploaderId: $uploaders->random()->id,
                    validatorId: fake()->boolean(70) ? $validators->random()->id : null
                );
            }
        }
    }

    private function attachToPlans($uploaders, $validators): void
    {
        foreach (ActionPlan::query()->inRandomOrder()->limit(55)->get() as $plan) {
            $count = fake()->numberBetween(1, 2);
            for ($i = 1; $i <= $count; $i++) {
                $this->createDocument(
                    documentableType: $plan->getMorphClass(),
                    documentableId: $plan->id,
                    title: fake()->randomElement([
                        'Plan d action consolide',
                        'Matrice de suivi des activites',
                        'Rapport d avancement du plan',
                    ]),
                    uploaderId: $uploaders->random()->id,
                    validatorId: fake()->boolean(60) ? $validators->random()->id : null
                );
            }
        }
    }

    private function attachToOperationalUpdates($uploaders, $validators): void
    {
        foreach (OperationalUpdate::query()->inRandomOrder()->limit(340)->get() as $update) {
            $count = fake()->numberBetween(1, 2);
            for ($i = 1; $i <= $count; $i++) {
                $this->createDocument(
                    documentableType: $update->getMorphClass(),
                    documentableId: $update->id,
                    title: fake()->randomElement([
                        'Preuve de mission terrain',
                        'Rapport technique d execution',
                        'Tableau de suivi mis a jour',
                        'Note de service d implementation',
                        'Fiche de suivi operationnel',
                    ]),
                    uploaderId: $uploaders->random()->id,
                    validatorId: fake()->boolean(45) ? $validators->random()->id : null
                );
            }
        }
    }

    private function createDocument(string $documentableType, int $documentableId, string $title, int $uploaderId, ?int $validatorId): void
    {
        $extensions = [
            ['ext' => 'pdf', 'mime' => 'application/pdf'],
            ['ext' => 'docx', 'mime' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
            ['ext' => 'xlsx', 'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
        ];
        $file = $extensions[array_rand($extensions)];
        $uuid = (string) Str::uuid();

        $status = fake()->randomElement(['active', 'active', 'draft', 'archived']);
        if ($validatorId === null && $status === 'active' && fake()->boolean(20)) {
            $status = 'draft';
        }

        Document::query()->create([
            'documentable_type' => $documentableType,
            'documentable_id' => $documentableId,
            'title' => $title,
            'reference' => sprintf('DOC-CEEAC-%s', strtoupper(Str::random(8))),
            'classification' => fake()->randomElement(['public', 'internal', 'confidential']),
            'status' => $status,
            'version' => fake()->numberBetween(1, 4),
            'original_name' => Str::slug($title).'-'.Str::lower(Str::random(5)).'.'.$file['ext'],
            'storage_path' => 'documents/demo/'.$uuid.'.'.$file['ext'],
            'mime_type' => $file['mime'],
            'size_bytes' => fake()->numberBetween(80_000, 4_500_000),
            'checksum_sha256' => hash('sha256', $uuid.$title),
            'description' => 'Document justificatif rattache au processus de mise en oeuvre et de validation.',
            'uploaded_by' => $uploaderId,
            'validated_by' => $validatorId,
            'validated_at' => $validatorId ? now()->subDays(fake()->numberBetween(1, 60)) : null,
        ]);
    }
}

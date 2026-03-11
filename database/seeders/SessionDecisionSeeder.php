<?php

namespace Database\Seeders;

use App\Models\CommunitySession;
use App\Models\Decision;
use App\Models\DecisionCategory;
use App\Models\DecisionType;
use App\Models\Domain;
use App\Models\Institution;
use App\Models\Organ;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

class SessionDecisionSeeder extends Seeder
{
    public function run(): void
    {
        $organs = Organ::query()->get();
        $creators = User::query()->role(['administrateur-metier', 'commissaire'])->get();
        $institutions = Institution::query()->get();
        $types = DecisionType::query()->get();
        $categories = DecisionCategory::query()->get();
        $domains = Domain::query()->get();

        $sessionTemplates = [
            ['type' => 'Ordinaire', 'title' => 'Session ordinaire de coordination strategique'],
            ['type' => 'Extraordinaire', 'title' => 'Session extraordinaire sur les priorites regionales'],
            ['type' => 'Technique', 'title' => 'Reunion technique de suivi des engagements'],
            ['type' => 'Statutaire', 'title' => 'Session statutaire des instances communautaires'],
        ];

        $locations = ['Libreville', 'Yaounde', 'Kinshasa', 'Brazzaville', 'Ndjamena', 'Bangui', 'Malabo', 'Kigali'];
        $topicPool = $this->decisionTopics();

        $decisionIndex = 1;

        for ($i = 1; $i <= 12; $i++) {
            $template = $sessionTemplates[($i - 1) % count($sessionTemplates)];
            $startDate = CarbonImmutable::now()->subMonths(18)->addDays($i * 45);
            $endDate = $startDate->addDays(fake()->numberBetween(1, 4));
            $status = $this->resolveSessionStatus($startDate, $endDate);

            $session = CommunitySession::query()->create([
                'organ_id' => $organs->random()->id,
                'code' => sprintf('SES-CEEAC-%04d', 2020 + $i),
                'type' => $template['type'],
                'title' => $template['title'].' '.(2020 + $i),
                'date_start' => $startDate->toDateString(),
                'date_end' => $endDate->toDateString(),
                'location' => $locations[array_rand($locations)],
                'status' => $status,
                'agenda' => 'Examen des decisions communautaires, suivi de la mise en oeuvre et arbitrages institutionnels.',
                'notes' => 'Session preparee avec dossier technique consolide et point de situation interdepartemental.',
                'minutes_document_path' => null,
                'created_by' => $creators->random()->id,
            ]);

            $decisionCount = fake()->numberBetween(4, 8);
            for ($j = 0; $j < $decisionCount; $j++) {
                $topic = $topicPool[array_rand($topicPool)];
                $statusAndProgress = $this->statusAndProgressProfile();
                $adoptionDate = $startDate->addDays(fake()->numberBetween(0, 3));
                $deadline = $adoptionDate->addMonths(fake()->numberBetween(6, 24));

                Decision::query()->create([
                    'session_id' => $session->id,
                    'code' => sprintf('DEC/CEEAC/%d/%03d', (int) $adoptionDate->format('Y'), $decisionIndex),
                    'title' => $topic['title'],
                    'summary' => $topic['summary'],
                    'description' => $topic['description'],
                    'legal_basis' => $topic['legal_basis'],
                    'type_id' => $types->random()->id,
                    'category_id' => $categories->random()->id,
                    'priority' => fake()->numberBetween(1, 5),
                    'domain_id' => $domains->random()->id,
                    'status' => $statusAndProgress['status'],
                    'date_adoption' => $adoptionDate->toDateString(),
                    'date_echeance' => $deadline->toDateString(),
                    'institution_id' => $institutions->random()->id,
                    'progress_rate' => $statusAndProgress['progress_rate'],
                    'created_by' => $creators->random()->id,
                ]);

                $decisionIndex++;
            }
        }
    }

    private function resolveSessionStatus(CarbonImmutable $startDate, CarbonImmutable $endDate): string
    {
        if ($startDate->greaterThan(CarbonImmutable::now()->addMonths(1))) {
            return 'planned';
        }

        if ($endDate->lessThan(CarbonImmutable::now()->subMonths(4))) {
            return fake()->randomElement(['closed', 'closed', 'held']);
        }

        if ($startDate->lessThanOrEqualTo(CarbonImmutable::now()) && $endDate->greaterThanOrEqualTo(CarbonImmutable::now())) {
            return 'held';
        }

        return fake()->randomElement(['planned', 'held', 'closed']);
    }

    /**
     * @return array{status:string,progress_rate:float}
     */
    private function statusAndProgressProfile(): array
    {
        $profiles = [
            ['status' => 'active', 'progress_rate' => fake()->randomFloat(2, 15, 55)],
            ['status' => 'in_progress', 'progress_rate' => fake()->randomFloat(2, 35, 80)],
            ['status' => 'validated', 'progress_rate' => fake()->randomFloat(2, 80, 100)],
            ['status' => 'closed', 'progress_rate' => 100.00],
            ['status' => 'in_progress', 'progress_rate' => fake()->randomFloat(2, 10, 45)],
        ];

        return $profiles[array_rand($profiles)];
    }

    /**
     * @return array<int, array{title:string,summary:string,description:string,legal_basis:string}>
     */
    private function decisionTopics(): array
    {
        return [
            [
                'title' => 'Acceleration de la facilitation douaniere sur les corridors prioritaires CEEAC',
                'summary' => 'Harmonisation progressive des procedures et reduction des delais de transit regional.',
                'description' => 'La decision fixe un cadre de modernisation des postes frontaliers, de digitalisation des formalites et de coordination interadministrative entre Etats membres.',
                'legal_basis' => 'Traite revise CEEAC, article relatif a l integration economique',
            ],
            [
                'title' => 'Mise en place d un dispositif regional d alerte precoce multisectoriel',
                'summary' => 'Renforcement du mecanisme d anticipation des risques securitaires et humanitaires.',
                'description' => 'La decision encadre la collecte d indicateurs critiques, le partage d information et la coordination des cellules nationales de veille.',
                'legal_basis' => 'Protocole CEEAC sur la paix et la securite',
            ],
            [
                'title' => 'Programme regional d interconnexion energetique et d acces durable',
                'summary' => 'Consolidation des projets de reseaux et gouvernance des investissements energetiques.',
                'description' => 'La decision precise les responsabilites institutionnelles, le calendrier de mise en oeuvre et les exigences de reporting technique trimestriel.',
                'legal_basis' => 'Reglement CEEAC sur les infrastructures communautaires',
            ],
            [
                'title' => 'Renforcement de la mobilite academique et professionnelle en Afrique centrale',
                'summary' => 'Operationalisation de mesures communes de circulation et reconnaissance des competences.',
                'description' => 'La decision institue un plan de mise en conformite documentaire, des guichets de coordination et un suivi periodique des resultats.',
                'legal_basis' => 'Acte additionnel CEEAC sur la libre circulation',
            ],
            [
                'title' => 'Cadre regional de reponse sanitaire coordonnee',
                'summary' => 'Convergence des dispositifs de surveillance epidemiologique et de reponse rapide.',
                'description' => 'La decision formalise des protocoles communs, la mobilisation des directions techniques et la production de rapports d execution harmonises.',
                'legal_basis' => 'Decision ministerielle CEEAC en matiere de sante publique',
            ],
            [
                'title' => 'Programme de transformation numerique des administrations communautaires',
                'summary' => 'Standardisation des processus, cybersecurite et interoperation des plateformes publiques.',
                'description' => 'La decision impose des objectifs annuels de dematerialisation, une gouvernance de donnees et un mecanisme de validation hierarchique des livrables.',
                'legal_basis' => 'Directive CEEAC sur la gouvernance numerique',
            ],
            [
                'title' => 'Mecanisme de suivi de la cooperation transfrontaliere locale',
                'summary' => 'Amelioration de la coordination des initiatives entre zones frontieres strategiques.',
                'description' => 'La decision precise les activites communes, les responsabilites des points focaux nationaux et les exigences de traçabilite documentaire.',
                'legal_basis' => 'Protocole regional de cooperation transfrontaliere',
            ],
        ];
    }
}

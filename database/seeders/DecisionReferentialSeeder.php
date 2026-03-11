<?php

namespace Database\Seeders;

use App\Models\DecisionCategory;
use App\Models\DecisionType;
use App\Models\Domain;
use Illuminate\Database\Seeder;

class DecisionReferentialSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Decision', 'code' => 'DEC', 'description' => 'Acte de decision communautaire'],
            ['name' => 'Reglement', 'code' => 'REG', 'description' => 'Acte reglementaire a portee generale'],
            ['name' => 'Directive', 'code' => 'DIR', 'description' => 'Orientation contraignante de mise en oeuvre'],
            ['name' => 'Resolution', 'code' => 'RES', 'description' => 'Acte de position institutionnelle'],
            ['name' => 'Recommandation', 'code' => 'REC', 'description' => 'Mesure d orientation politique'],
        ];

        foreach ($types as $type) {
            DecisionType::query()->updateOrCreate(['code' => $type['code']], $type);
        }

        $categories = [
            ['name' => 'Politique', 'code' => 'POL', 'description' => 'Decisions de pilotage politique'],
            ['name' => 'Technique', 'code' => 'TEC', 'description' => 'Decisions techniques sectorielles'],
            ['name' => 'Administrative', 'code' => 'ADM', 'description' => 'Organisation et fonctionnement'],
            ['name' => 'Financiere', 'code' => 'FIN', 'description' => 'Budget et financement'],
            ['name' => 'Strategique', 'code' => 'STR', 'description' => 'Transformation et priorites regionales'],
        ];

        foreach ($categories as $category) {
            DecisionCategory::query()->updateOrCreate(['code' => $category['code']], $category);
        }

        $rootDomains = [
            ['code' => 'INT-ECO', 'name' => 'Integration economique', 'description' => 'Commerce, chaines de valeur et marche commun'],
            ['code' => 'PAIX-SEC', 'name' => 'Paix et securite', 'description' => 'Prevention des conflits et stabilite regionale'],
            ['code' => 'INF-ENE', 'name' => 'Infrastructures et energie', 'description' => 'Corridors, interconnexions et mobilite'],
            ['code' => 'SANTE-SOC', 'name' => 'Sante et developpement social', 'description' => 'Sante publique, education et inclusion'],
            ['code' => 'GOUV-NUM', 'name' => 'Gouvernance et numerique', 'description' => 'Performance publique et transformation digitale'],
            ['code' => 'ENV-CLIM', 'name' => 'Environnement et climat', 'description' => 'Gestion durable des ressources et resilience'],
        ];

        $domainMap = [];
        foreach ($rootDomains as $domain) {
            $model = Domain::query()->updateOrCreate(
                ['code' => $domain['code']],
                [
                    'name' => $domain['name'],
                    'description' => $domain['description'],
                    'parent_id' => null,
                ]
            );
            $domainMap[$domain['code']] = $model->id;
        }

        $subDomains = [
            ['code' => 'DOU-FAC', 'name' => 'Facilitation douaniere', 'parent' => 'INT-ECO'],
            ['code' => 'MOB-CIT', 'name' => 'Mobilite citoyenne', 'parent' => 'INT-ECO'],
            ['code' => 'COOP-FRT', 'name' => 'Cooperation transfrontaliere', 'parent' => 'PAIX-SEC'],
            ['code' => 'ALER-PRC', 'name' => 'Alerte precoce', 'parent' => 'PAIX-SEC'],
            ['code' => 'COR-LOG', 'name' => 'Corridors logistiques', 'parent' => 'INF-ENE'],
            ['code' => 'NUM-ADM', 'name' => 'Administration numerique', 'parent' => 'GOUV-NUM'],
        ];

        foreach ($subDomains as $subDomain) {
            Domain::query()->updateOrCreate(
                ['code' => $subDomain['code']],
                [
                    'name' => $subDomain['name'],
                    'description' => 'Sous-domaine operationnel',
                    'parent_id' => $domainMap[$subDomain['parent']] ?? null,
                ]
            );
        }
    }
}

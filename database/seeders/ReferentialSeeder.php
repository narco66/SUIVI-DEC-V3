<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Department;
use App\Models\Direction;
use App\Models\Institution;
use App\Models\Organ;
use Illuminate\Database\Seeder;

class ReferentialSeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            ['name' => 'Angola', 'code_iso' => 'AGO'],
            ['name' => 'Burundi', 'code_iso' => 'BDI'],
            ['name' => 'Cameroun', 'code_iso' => 'CMR'],
            ['name' => 'Republique du Congo', 'code_iso' => 'COG'],
            ['name' => 'Gabon', 'code_iso' => 'GAB'],
            ['name' => 'Guinee Equatoriale', 'code_iso' => 'GNQ'],
            ['name' => 'Republique Centrafricaine', 'code_iso' => 'CAF'],
            ['name' => 'Republique Democratique du Congo', 'code_iso' => 'COD'],
            ['name' => 'Rwanda', 'code_iso' => 'RWA'],
            ['name' => 'Sao Tome-et-Principe', 'code_iso' => 'STP'],
            ['name' => 'Tchad', 'code_iso' => 'TCD'],
        ];

        foreach ($countries as $country) {
            Country::query()->updateOrCreate(
                ['code_iso' => $country['code_iso']],
                [
                    'name' => $country['name'],
                    'region' => 'CEEAC',
                    'flag_url' => null,
                ]
            );
        }

        $gabon = Country::query()->where('code_iso', 'GAB')->first();
        $rdc = Country::query()->where('code_iso', 'COD')->first();
        $cameroon = Country::query()->where('code_iso', 'CMR')->first();

        $institutions = [
            [
                'code' => 'CEEAC-COM',
                'name' => 'Commission de la Communaute Economique des Etats de l Afrique Centrale',
                'type' => 'Commission',
                'country_id' => $gabon?->id,
            ],
            [
                'code' => 'CEEAC-SG',
                'name' => 'Secretariat General de la CEEAC',
                'type' => 'Secretariat',
                'country_id' => $gabon?->id,
            ],
            [
                'code' => 'CEEAC-PAX',
                'name' => 'Mecanisme de Paix et Securite de l Afrique Centrale',
                'type' => 'Mecanisme specialise',
                'country_id' => $cameroon?->id,
            ],
            [
                'code' => 'CEEAC-INF',
                'name' => 'Agence regionale des infrastructures et corridors',
                'type' => 'Agence',
                'country_id' => $rdc?->id,
            ],
        ];

        foreach ($institutions as $institution) {
            Institution::query()->updateOrCreate(['code' => $institution['code']], $institution);
        }

        $commission = Institution::query()->where('code', 'CEEAC-COM')->first();

        $departments = [
            ['code' => 'DEP-IER', 'name' => 'Departement Integration Economique Regionale', 'type' => 'technique'],
            ['code' => 'DEP-PAS', 'name' => 'Departement Paix et Securite', 'type' => 'technique'],
            ['code' => 'DEP-ISH', 'name' => 'Departement Infrastructures, Energie et Habitat', 'type' => 'technique'],
            ['code' => 'DEP-DSN', 'name' => 'Departement Developpement Social et Numerique', 'type' => 'technique'],
            ['code' => 'DEP-AJS', 'name' => 'Departement Affaires Juridiques et Standards', 'type' => 'appui'],
            ['code' => 'DEP-AFS', 'name' => 'Departement Administration, Finances et Services', 'type' => 'appui'],
        ];

        foreach ($departments as $department) {
            Department::query()->updateOrCreate(
                ['code' => $department['code']],
                [
                    'institution_id' => $commission?->id,
                    'name' => $department['name'],
                    'type' => $department['type'],
                    'commissaire_id' => null,
                ]
            );
        }

        $directionsByDepartment = [
            'DEP-IER' => [
                ['code' => 'DIR-COM', 'name' => 'Direction Commerce et Facilitation'],
                ['code' => 'DIR-MOB', 'name' => 'Direction Mobilite et Libre Circulation'],
            ],
            'DEP-PAS' => [
                ['code' => 'DIR-APS', 'name' => 'Direction Alerte Precoce et Stabilite'],
                ['code' => 'DIR-COO', 'name' => 'Direction Cooperation transfrontaliere'],
            ],
            'DEP-ISH' => [
                ['code' => 'DIR-COR', 'name' => 'Direction Corridors et Logistique regionale'],
                ['code' => 'DIR-ENE', 'name' => 'Direction Energie et Interconnexions'],
            ],
            'DEP-DSN' => [
                ['code' => 'DIR-SAN', 'name' => 'Direction Sante et Protection sociale'],
                ['code' => 'DIR-DIG', 'name' => 'Direction Transformation numerique'],
            ],
            'DEP-AJS' => [
                ['code' => 'DIR-JUR', 'name' => 'Direction Affaires juridiques'],
                ['code' => 'DIR-COMPL', 'name' => 'Direction Conformite et suivi normatif'],
            ],
            'DEP-AFS' => [
                ['code' => 'DIR-BUD', 'name' => 'Direction Budget et controle de gestion'],
                ['code' => 'DIR-RH', 'name' => 'Direction Ressources humaines et moyens generaux'],
            ],
        ];

        foreach ($directionsByDepartment as $departmentCode => $directions) {
            $department = Department::query()->where('code', $departmentCode)->first();
            if (! $department) {
                continue;
            }

            foreach ($directions as $direction) {
                Direction::query()->updateOrCreate(
                    ['code' => $direction['code']],
                    [
                        'department_id' => $department->id,
                        'name' => $direction['name'],
                        'director_id' => null,
                    ]
                );
            }
        }

        $conference = Organ::query()->updateOrCreate(
            ['code' => 'ORG-CCEG'],
            ['name' => 'Conference des Chefs d Etat et de Gouvernement', 'level' => 'strategique', 'parent_id' => null]
        );

        $council = Organ::query()->updateOrCreate(
            ['code' => 'ORG-CM'],
            ['name' => 'Conseil des Ministres', 'level' => 'deliberant', 'parent_id' => $conference->id]
        );

        Organ::query()->updateOrCreate(
            ['code' => 'ORG-CTM'],
            ['name' => 'Comite Technique Ministeriel', 'level' => 'technique', 'parent_id' => $council->id]
        );

        Organ::query()->updateOrCreate(
            ['code' => 'ORG-COPIL'],
            ['name' => 'Comite de Pilotage de la mise en oeuvre', 'level' => 'operationnel', 'parent_id' => $council->id]
        );
    }
}

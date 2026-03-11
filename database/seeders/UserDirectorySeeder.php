<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Department;
use App\Models\Direction;
use App\Models\Institution;
use App\Models\NotificationPreference;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserDirectorySeeder extends Seeder
{
    public function run(): void
    {
        $defaultPassword = Hash::make('Acces@CEEAC2026');
        $commission = Institution::query()->where('code', 'CEEAC-COM')->first();

        $accounts = [
            ['code' => 'USR-SADM-001', 'name' => 'Aurelien Mvomo', 'email' => 'superadmin@ceeac.int', 'role' => 'super-admin', 'department' => null, 'direction' => null, 'country' => 'GAB'],
            ['code' => 'USR-ATEC-001', 'name' => 'Brigitte Nziengui', 'email' => 'admin.tech@ceeac.int', 'role' => 'admin-technique', 'department' => 'DEP-AFS', 'direction' => 'DIR-DIG', 'country' => 'GAB'],
            ['code' => 'USR-AMET-001', 'name' => 'Paul Ewane', 'email' => 'admin.metier@ceeac.int', 'role' => 'administrateur-metier', 'department' => 'DEP-IER', 'direction' => 'DIR-COM', 'country' => 'CMR'],
            ['code' => 'USR-PRES-001', 'name' => 'Jean-Claude Ondo', 'email' => 'presidence@ceeac.int', 'role' => 'presidence', 'department' => null, 'direction' => null, 'country' => 'GAB'],
            ['code' => 'USR-VP-001', 'name' => 'Anastasie Ibinga', 'email' => 'vice.presidence@ceeac.int', 'role' => 'vice-presidence', 'department' => null, 'direction' => null, 'country' => 'GAB'],
            ['code' => 'USR-SG-001', 'name' => 'Narcisse Motinga', 'email' => 'sg@ceeac.int', 'role' => 'secretaire-general', 'department' => null, 'direction' => null, 'country' => 'COG'],
            ['code' => 'USR-COM-001', 'name' => 'Helene Nzinga', 'email' => 'commissaire.ier@ceeac.int', 'role' => 'commissaire', 'department' => 'DEP-IER', 'direction' => null, 'country' => 'RDC'],
            ['code' => 'USR-COM-002', 'name' => 'Cyriaque Mahamat', 'email' => 'commissaire.pas@ceeac.int', 'role' => 'commissaire', 'department' => 'DEP-PAS', 'direction' => null, 'country' => 'TCD'],
            ['code' => 'USR-COM-003', 'name' => 'Leonce Biyogo', 'email' => 'commissaire.ish@ceeac.int', 'role' => 'commissaire', 'department' => 'DEP-ISH', 'direction' => null, 'country' => 'GNQ'],
            ['code' => 'USR-COM-004', 'name' => 'Gloria Munezero', 'email' => 'commissaire.dsn@ceeac.int', 'role' => 'commissaire', 'department' => 'DEP-DSN', 'direction' => null, 'country' => 'RWA'],
            ['code' => 'USR-ROP-001', 'name' => 'Olivier Mokoko', 'email' => 'resp.commerce@ceeac.int', 'role' => 'responsable-operationnel', 'department' => 'DEP-IER', 'direction' => 'DIR-COM', 'country' => 'COG'],
            ['code' => 'USR-ROP-002', 'name' => 'Beatrice Obiang', 'email' => 'resp.mobilite@ceeac.int', 'role' => 'responsable-operationnel', 'department' => 'DEP-IER', 'direction' => 'DIR-MOB', 'country' => 'GNQ'],
            ['code' => 'USR-ROP-003', 'name' => 'Theophile Abena', 'email' => 'resp.securite@ceeac.int', 'role' => 'responsable-operationnel', 'department' => 'DEP-PAS', 'direction' => 'DIR-APS', 'country' => 'CMR'],
            ['code' => 'USR-ROP-004', 'name' => 'Carine Ekila', 'email' => 'resp.cooperation@ceeac.int', 'role' => 'responsable-operationnel', 'department' => 'DEP-PAS', 'direction' => 'DIR-COO', 'country' => 'CAF'],
            ['code' => 'USR-ROP-005', 'name' => 'Samuel Moussavou', 'email' => 'resp.corridors@ceeac.int', 'role' => 'responsable-operationnel', 'department' => 'DEP-ISH', 'direction' => 'DIR-COR', 'country' => 'GAB'],
            ['code' => 'USR-ROP-006', 'name' => 'Yolande Moundounga', 'email' => 'resp.energie@ceeac.int', 'role' => 'responsable-operationnel', 'department' => 'DEP-ISH', 'direction' => 'DIR-ENE', 'country' => 'GAB'],
            ['code' => 'USR-ROP-007', 'name' => 'Mireille Ndong', 'email' => 'resp.sante@ceeac.int', 'role' => 'responsable-operationnel', 'department' => 'DEP-DSN', 'direction' => 'DIR-SAN', 'country' => 'GAB'],
            ['code' => 'USR-ROP-008', 'name' => 'Blaise Ntumi', 'email' => 'resp.numerique@ceeac.int', 'role' => 'responsable-operationnel', 'department' => 'DEP-DSN', 'direction' => 'DIR-DIG', 'country' => 'COD'],
            ['code' => 'USR-PF-001', 'name' => 'Arsene Bangui', 'email' => 'pointfocal.rca@ceeac.int', 'role' => 'point-focal', 'department' => 'DEP-PAS', 'direction' => 'DIR-COO', 'country' => 'CAF'],
            ['code' => 'USR-PF-002', 'name' => 'Delphine Rukundo', 'email' => 'pointfocal.rwanda@ceeac.int', 'role' => 'point-focal', 'department' => 'DEP-IER', 'direction' => 'DIR-MOB', 'country' => 'RWA'],
            ['code' => 'USR-PF-003', 'name' => 'Fidele Mba', 'email' => 'pointfocal.gabon@ceeac.int', 'role' => 'point-focal', 'department' => 'DEP-ISH', 'direction' => 'DIR-COR', 'country' => 'GAB'],
            ['code' => 'USR-VAL-001', 'name' => 'Patrick Nguema', 'email' => 'validateur.1@ceeac.int', 'role' => 'validateur', 'department' => 'DEP-AJS', 'direction' => 'DIR-COMPL', 'country' => 'CMR'],
            ['code' => 'USR-VAL-002', 'name' => 'Jeanne Nsimba', 'email' => 'validateur.2@ceeac.int', 'role' => 'validateur', 'department' => 'DEP-AJS', 'direction' => 'DIR-JUR', 'country' => 'COD'],
            ['code' => 'USR-OBS-001', 'name' => 'Basile Moukouri', 'email' => 'observateur@ceeac.int', 'role' => 'observateur', 'department' => 'DEP-AFS', 'direction' => 'DIR-BUD', 'country' => 'AGO'],
            ['code' => 'USR-AUD-001', 'name' => 'Nadine Mbolo', 'email' => 'audit@ceeac.int', 'role' => 'lecteur-audit', 'department' => 'DEP-AFS', 'direction' => 'DIR-BUD', 'country' => 'GAB'],
        ];

        foreach ($accounts as $account) {
            $department = $account['department']
                ? Department::query()->where('code', $account['department'])->first()
                : null;
            $direction = $account['direction']
                ? Direction::query()->where('code', $account['direction'])->first()
                : null;
            $country = Country::query()->where('code_iso', $account['country'])->first();

            $user = User::query()->updateOrCreate(
                ['email' => $account['email']],
                [
                    'code' => $account['code'],
                    'name' => $account['name'],
                    'phone' => '+241'.fake()->numerify('0########'),
                    'institution_id' => $commission?->id,
                    'department_id' => $department?->id,
                    'direction_id' => $direction?->id,
                    'country_id' => $country?->id,
                    'is_active' => true,
                    'must_change_password' => false,
                    'password_changed_at' => now(),
                    'last_login_at' => now()->subDays(fake()->numberBetween(0, 25)),
                    'locale' => 'fr',
                    'timezone' => 'Africa/Libreville',
                    'email_verified_at' => now(),
                    'password' => $defaultPassword,
                ]
            );

            $role = Role::query()->where('name', $account['role'])->first();
            if ($role) {
                $user->syncRoles([$role->name]);
            }

            NotificationPreference::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'validation_submitted_database' => true,
                    'validation_submitted_mail' => fake()->boolean(20),
                    'validation_final_database' => true,
                    'validation_final_mail' => fake()->boolean(20),
                    'operational_alert_database' => true,
                    'operational_alert_mail' => fake()->boolean(15),
                    'decision_update_database' => true,
                    'decision_update_mail' => fake()->boolean(10),
                    'system_database' => true,
                    'system_mail' => fake()->boolean(10),
                ]
            );
        }

        $this->bindCommissionersAndDirectors();
    }

    private function bindCommissionersAndDirectors(): void
    {
        $commissioners = [
            'DEP-IER' => 'commissaire.ier@ceeac.int',
            'DEP-PAS' => 'commissaire.pas@ceeac.int',
            'DEP-ISH' => 'commissaire.ish@ceeac.int',
            'DEP-DSN' => 'commissaire.dsn@ceeac.int',
        ];

        foreach ($commissioners as $departmentCode => $email) {
            $department = Department::query()->where('code', $departmentCode)->first();
            $commissioner = User::query()->where('email', $email)->first();
            if ($department && $commissioner) {
                $department->update(['commissaire_id' => $commissioner->id]);
            }
        }

        $directors = [
            'DIR-COM' => 'resp.commerce@ceeac.int',
            'DIR-MOB' => 'resp.mobilite@ceeac.int',
            'DIR-APS' => 'resp.securite@ceeac.int',
            'DIR-COO' => 'resp.cooperation@ceeac.int',
            'DIR-COR' => 'resp.corridors@ceeac.int',
            'DIR-ENE' => 'resp.energie@ceeac.int',
            'DIR-SAN' => 'resp.sante@ceeac.int',
            'DIR-DIG' => 'resp.numerique@ceeac.int',
            'DIR-COMPL' => 'validateur.1@ceeac.int',
            'DIR-JUR' => 'validateur.2@ceeac.int',
            'DIR-BUD' => 'audit@ceeac.int',
            'DIR-RH' => 'admin.tech@ceeac.int',
        ];

        foreach ($directors as $directionCode => $email) {
            $direction = Direction::query()->where('code', $directionCode)->first();
            $director = User::query()->where('email', $email)->first();
            if ($direction && $director) {
                $direction->update(['director_id' => $director->id]);
            }
        }
    }
}

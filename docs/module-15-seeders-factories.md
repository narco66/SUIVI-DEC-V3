# MODULE 15 - Seeders et Factories

## Objectif
Industrialiser la generation de donnees de reference, de test et de demonstration via:
- factories relationnelles coherentes,
- seeders scenarises de bout en bout.

## Regles metier
- Les factories doivent produire des objets valides avec dependencies resolues.
- Les seeders doivent generer un graphe metier complet (sessions -> decisions -> planification -> suivi -> validation -> documents).
- Les donnees de demo sont activables sans impacter les environnements sensibles.

## Schema de donnees
- Aucune nouvelle table.
- Alimentation coherente de l'ensemble des tables metier existantes.

## Fichiers crees/modifies
- Factories:
  - `database/factories/CountryFactory.php`
  - `database/factories/InstitutionFactory.php`
  - `database/factories/OrganFactory.php`
  - `database/factories/CommunitySessionFactory.php`
  - `database/factories/DecisionFactory.php`
  - `database/factories/ActionPlanFactory.php`
  - `database/factories/StrategicAxisFactory.php`
  - `database/factories/PlanActionFactory.php`
  - `database/factories/ActivityFactory.php`
  - `database/factories/OperationalUpdateFactory.php`
  - `database/factories/DocumentFactory.php`
  - `database/factories/ValidationWorkflowFactory.php`
  - `database/factories/ValidationStepFactory.php`
  - `database/factories/ValidationRequestFactory.php`
  - `database/factories/SystemSettingFactory.php`
- Seeders:
  - `database/seeders/DemoDataSeeder.php`
  - `database/seeders/DatabaseSeeder.php` (activation conditionnelle via `APP_DEMO_DATA`)
- Modeles ajustes (`HasFactory`):
  - `Country`, `Institution`, `Organ`, `CommunitySession`, `Decision`, `ActionPlan`,
    `StrategicAxis`, `PlanAction`, `Activity`, `OperationalUpdate`, `Document`,
    `ValidationWorkflow`, `ValidationStep`, `ValidationRequest`, `SystemSetting`
- Tests:
  - `tests/Feature/SeedersFactoriesModuleTest.php`

## Integration
- Jeu de demo complet disponible par:
  - `php artisan db:seed --class=DemoDataSeeder`
- Activation automatique possible:
  - definir `APP_DEMO_DATA=true` puis lancer `php artisan db:seed`

## Tests prevus
- Creation coherente des objets via factories.
- Verification qu'un seeding demo peuple les modules clefs.

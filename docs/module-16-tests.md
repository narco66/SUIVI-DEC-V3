# MODULE 16 - Tests (Renforcement)

## Objectif
Augmenter la couverture sur les flux critiques avec des tests d'integration et unitaires orientes securite, circuit de validation et observabilite.

## Regles metier ciblees
- Validation hierarchique multi-niveaux (progression d'etapes puis cloture).
- Audit obligatoire des exports reporting.
- Resolution des canaux de notification selon preferences utilisateur.
- Emission d'alertes operationnelles critiques aux acteurs cibles.

## Schema de donnees
- Aucun schema supplementaire.
- Verification des interactions sur:
  - `validation_requests`, `validation_actions`, `decisions`
  - `audit_logs`
  - `notification_preferences`, `notifications`
  - `operational_updates`

## Fichiers crees
- `tests/Unit/NotificationDispatcherTest.php`
- `tests/Feature/Admin/ValidationMultiLevelFlowTest.php`
- `tests/Feature/Admin/ReportingAuditTrailTest.php`
- `tests/Feature/Admin/OperationalAlertDispatchJobTest.php`

## Integration
- Les tests s'appuient sur le socle RBAC seeded (`RbacSeeder`) et les routes/metiers existants.
- Les tests de notifications utilisent `Notification::fake()`.
- Les tests de jobs utilisent execution explicite de `handle()`.

## Tests ajoutes
- Dispatcher:
  - canaux par defaut si preference absente
  - canaux personnalises selon preference
- Validation:
  - approbation niveau 1 -> passage niveau 2
  - approbation niveau 2 -> statut final `approved` + decision `validated`
- Rapports:
  - export -> ecriture d'une trace `audit_logs.action = exported`
- Job alerte:
  - statut critique -> notification du rapporteur et des commissaires

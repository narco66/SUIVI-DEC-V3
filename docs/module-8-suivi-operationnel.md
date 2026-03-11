# MODULE 8 - Suivi operationnel

## Objectif
Assurer un suivi terrain structure de l'execution des actions, activites et livrables, avec niveau d'avancement, risques, blocages et trajectoire de correction.

## Regles metier
- Un suivi operationnel cible une entite polymorphe: `action`, `activity` ou `deliverable`.
- Chaque suivi est date (`report_date`) et porte un statut normalise.
- Le taux d'avancement est obligatoire entre `0` et `100`.
- Le flux de validation est nativement integre (`draft`, `submitted`, `approved`, `rejected`).
- Seuls les profils detenant `operational.manage` peuvent administrer le module.
- Toute creation/modification/suppression est auditee via `RecordsAuditTrail`.

## Schema de donnees
- Table `operational_updates`:
  - Cible: `trackable_type`, `trackable_id`
  - Contexte: `actor_assignment_id`, `reported_by`, `report_date`
  - Pilotage: `status`, `progress_rate`, `validation_state`
  - Qualitatif: `achievements`, `blockers`, `risks`, `corrective_actions`, `next_step`, `evidence`
  - Delai: `next_due_date`
  - Validation: `validated_by`, `validated_at`, `validation_comment`
  - Audit technique: `timestamps`, `softDeletes`

## Fichiers crees ou modifies
- `database/migrations/2026_03_10_190000_create_operational_updates_table.php`
- `app/Models/OperationalUpdate.php`
- `app/Models/PlanAction.php`
- `app/Models/Activity.php`
- `app/Models/Deliverable.php`
- `app/Http/Requests/StoreOperationalUpdateRequest.php`
- `app/Http/Requests/UpdateOperationalUpdateRequest.php`
- `app/Http/Controllers/Admin/OperationalUpdateController.php`
- `resources/views/admin/operational-updates/index.blade.php`
- `resources/views/admin/operational-updates/create.blade.php`
- `resources/views/admin/operational-updates/edit.blade.php`
- `resources/views/admin/operational-updates/partials/form.blade.php`
- `routes/web.php`
- `resources/views/layouts/app.blade.php`
- `database/seeders/RbacSeeder.php`
- `tests/Feature/Admin/OperationalUpdateManagementTest.php`

## Integration
- Route CRUD admin: `/admin/operational-updates`.
- Menu principal: entree `Suivi`.
- Formulaire dynamique Alpine.js pour changer de type d'entite suivie sans rechargement.
- Validation centralisee par FormRequests.
- Permission RBAC ajoutee: `operational.manage`.

## Tests prevus
- Refus d'acces sans permission.
- Creation d'un suivi operationnel sur une action.
- Mise a jour de l'etat de validation vers `approved` avec horodatage de validation.

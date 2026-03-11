# MODULE 9 - Validations

## Objectif
Industrialiser les validations hierarchiques des decisions et des suivis operationnels avec circuit formel, journal des actions, notifications et audit.

## Regles metier
- Une demande de validation cible une entite metier polymorphe (`Decision`, `OperationalUpdate`).
- Une demande commence en `draft`, puis passe en `submitted`.
- Le workflow est compose d'etapes ordonnees (`level`) avec role de validation et seuil d'approbation (`min_approvals`).
- L'approbation finale positionne la demande en `approved`; un rejet la positionne en `rejected`.
- Les validations sont securisees par `Policy`:
  - `validation.manage` pour creation/edition/soumission
  - `validation.approve` pour approbation/rejet
- Effets metier:
  - Decision approuvee -> statut `validated`
  - Suivi operationnel approuve/rejete -> synchronisation `validation_state`
- Notifications envoyees aux validateurs de l'etape courante et au demandeur en fin de circuit.

## Schema de donnees
- `validation_workflows` (`code`, `name`, `is_active`)
- `validation_steps` (`workflow_id`, `level`, `role_name`, `min_approvals`)
- `validation_requests` (`workflow_id`, morph `validatable`, `requested_by`, `status`, `current_level`, dates de soumission/cloture)
- `validation_actions` (`validation_request_id`, `validation_step_id`, `acted_by`, `action`, `comment`, `acted_at`)
- `notifications` (support notifications Laravel)

## Fichiers crees/modifies
- `database/migrations/2026_03_10_200000_create_notifications_table.php`
- `database/migrations/2026_03_10_201000_create_validation_tables.php`
- `app/Models/ValidationWorkflow.php`
- `app/Models/ValidationStep.php`
- `app/Models/ValidationRequest.php`
- `app/Models/ValidationAction.php`
- `app/Http/Requests/Admin/StoreValidationRequest.php`
- `app/Http/Requests/Admin/UpdateValidationRequest.php`
- `app/Http/Requests/Admin/ValidationActionRequest.php`
- `app/Http/Controllers/Admin/ValidationRequestController.php`
- `app/Notifications/ValidationWorkflowNotification.php`
- `app/Policies/ValidationRequestPolicy.php`
- `app/Providers/AppServiceProvider.php`
- `app/Models/Decision.php`
- `app/Models/OperationalUpdate.php`
- `routes/web.php`
- `resources/views/layouts/app.blade.php`
- `resources/views/admin/validations/index.blade.php`
- `resources/views/admin/validations/create.blade.php`
- `resources/views/admin/validations/edit.blade.php`
- `resources/views/admin/validations/partials/form.blade.php`
- `database/seeders/RbacSeeder.php`
- `database/seeders/ValidationWorkflowSeeder.php`
- `database/seeders/DatabaseSeeder.php`
- `tests/Feature/Admin/ValidationManagementTest.php`

## Integration
- Nouveau module admin: `/admin/validations`.
- Actions de workflow:
  - `POST /admin/validations/{validation}/submit`
  - `POST /admin/validations/{validation}/approve`
  - `POST /admin/validations/{validation}/reject`
- Navigation ajoutee via menu `Validations`.
- Trajectoire de validation appliquee sur les entites metier de reference.

## Tests prevus
- Blocage acces sans droits de validation.
- Creation + soumission d'une demande de validation.
- Approbation au bon niveau hierarchique et impact sur le statut metier.

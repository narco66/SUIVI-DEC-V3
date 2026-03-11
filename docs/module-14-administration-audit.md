# MODULE 14 - Administration et Audit

## Objectif
Centraliser la gouvernance technique et la tracabilite avec:
- une console d'audit exploitable et exportable,
- une administration des parametres systeme securisee.

## Regles metier
- Acces audit:
  - `audit.read` pour consulter
  - `audit.export` pour exporter CSV
- Acces parametres:
  - `settings.manage` pour CRUD
- Parametres systeme:
  - typage de valeur (`string`, `number`, `boolean`, `json`)
  - option de chiffrement applicatif via `Crypt`
  - valeurs chiffrees masquees dans l'interface

## Schema de donnees
- Reutilisation de `audit_logs` et `system_settings`.
- Pas de nouvelle table.

## Fichiers crees/modifies
- `app/Http/Controllers/Admin/AuditLogController.php`
- `app/Http/Controllers/Admin/SystemSettingController.php`
- `app/Http/Requests/Admin/UpdateSystemSettingRequest.php`
- `resources/views/admin/audit/index.blade.php`
- `resources/views/admin/settings/index.blade.php`
- `resources/views/admin/settings/create.blade.php`
- `resources/views/admin/settings/edit.blade.php`
- `resources/views/admin/settings/partials/form.blade.php`
- `routes/web.php`
- `resources/views/layouts/app.blade.php`
- `tests/Feature/Admin/AuditAndSettingsModuleTest.php`

## Integration
- Routes audit:
  - `GET /admin/audit`
  - `GET /admin/audit/export/csv`
- Routes parametres:
  - `resource /admin/settings`
- Menu principal enrichi avec `Audit` et `Parametres`.
- Filtrage audit par action, utilisateur, dates et recherche textuelle.

## Tests prevus
- Interdiction audit sans permission.
- Consultation + export CSV avec role audit.
- CRUD complet des parametres systeme pour gestionnaire habilite.

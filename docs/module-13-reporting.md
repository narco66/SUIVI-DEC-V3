# MODULE 13 - Rapports

## Objectif
Industrialiser la production de rapports institutionnels filtrables, avec exports Excel/PDF et audit des exports.

## Regles metier
- Acces strictement reserve a `report.generate`.
- Filtrage periodique (`from`, `to`) sur la creation des donnees.
- Exports disponibles:
  - Decisions en Excel
  - Suivi operationnel en Excel
  - Rapport global consolide en PDF
- Chaque export est journalise dans la piste d'audit (`AuditAction::EXPORTED`).

## Schema de donnees
- Pas de nouvelle table.
- Exploitation de:
  - `decisions`
  - `operational_updates`
  - `validation_requests`
  - `audit_logs`

## Fichiers crees/modifies
- `app/Http/Controllers/Admin/ReportingController.php`
- `app/Exports/DecisionsReportExport.php`
- `app/Exports/OperationalUpdatesReportExport.php`
- `routes/web.php`
- `resources/views/layouts/app.blade.php`
- `resources/views/admin/reports/index.blade.php`
- `resources/views/admin/reports/pdf.blade.php`
- `tests/Feature/Admin/ReportingModuleTest.php`

## Integration
- Routes:
  - `GET /admin/reports`
  - `GET /admin/reports/export/decisions-excel`
  - `GET /admin/reports/export/operational-excel`
  - `GET /admin/reports/export/global-pdf`
- Menu principal enrichi avec `Rapports`.
- Export Excel avec Laravel Excel, PDF avec DomPDF.

## Tests prevus
- Blocage acces sans `report.generate`.
- Acces au tableau de reporting avec role habilite.
- Exports Excel et PDF operationnels.

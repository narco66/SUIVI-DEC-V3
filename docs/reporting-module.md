# Module de rapports institutionnels - SUIVI-DEC

## 1. Fonctionnement general

Le module est disponible via `GET /admin/reports` et repose sur :

- `App\Http\Requests\Admin\ReportingFilterRequest` : validation stricte des filtres.
- `App\Services\Reporting\InstitutionalReportService` : logique metier des rapports.
- `App\Http\Controllers\Admin\ReportingController` : orchestration UI + exports.
- `resources/views/admin/reports/index.blade.php` : interface des rapports.
- `resources/views/admin/reports/pdf.blade.php` : restitution PDF institutionnelle.

Les rapports disponibles sont :

1. `plan-progress` : avancement global des plans.
2. `axis` : execution par axe strategique.
3. `responsible` : charge/execution par responsable.
4. `delays` : retards activites/jalons/livrables.
5. `deliverables` : suivi de production et couverture documentaire.
6. `decision` : suivi analytique par decision.
7. `session` : suivi consolide par session/reunion.
8. `pending-validations` : validations en attente avec age/criticite.
9. `period-comparison` : comparaison periode courante vs precedente.
10. `update-compliance` : conformite des mises a jour par responsable.
11. `audit-modifications` : traçabilite des modifications et exports.
12. `executive-performance` : score global de performance institutionnelle.

## 2. Exports

Route unifiee :

- `GET /admin/reports/export/{report}/{format}`
- `report`: `plan-progress|axis|responsible|delays|deliverables|decision|session|pending-validations|period-comparison|update-compliance|audit-modifications|executive-performance`
- `format`: `pdf|excel|csv`

Permissions :

- consultation : `report.generate`
- export : `report.export`

Chaque export est journalise dans `audit_logs` avec :

- type de rapport
- format
- volume de lignes
- filtres appliques

Cas particulier PDF executif :

- Le rapport `executive-performance` utilise `resources/views/admin/reports/pdf-executive.blade.php`.
- Format portrait, synthese courte pour la hierarchie (top 3, risques, recommandations).

## 3. Ajouter un nouveau rapport

1. Ajouter la cle du rapport dans `InstitutionalReportService::catalog()`.
2. Ajouter une methode `build...Report(array $filters): array` retournant :
   - `columns` (cle => libelle)
   - `rows` (lignes de donnees)
   - `kpis` (label + value)
3. Mapper la cle vers la methode dans `InstitutionalReportService::build()`.
4. Ajouter la cle au `Rule::in(...)` du `ReportingFilterRequest`.
5. Ajouter la cle aux contraintes de route `whereIn('report', [...])` dans `routes/web.php`.

Le rendu UI/PDF/Excel/CSV est automatique si la structure `columns/rows/kpis` est respectee.

## 4. Maintenance

Points de controle periodiques :

1. Verifier la qualite des donnees sources (statuts, dates, affectations).
2. Verifier les index SQL de reporting (migration `2026_03_11_080000_add_reporting_performance_indexes.php`).
3. Verifier la coherence des permissions (`report.generate`, `report.export`) via `RbacSeeder`.
4. Executer les tests de non-regression :
   - `php artisan test tests/Feature/Admin/ReportingModuleTest.php`
   - `php artisan test tests/Feature/Admin/ReportingAuditTrailTest.php`
5. Surveiller les logs d'export volumineux pour anticiper les optimisations memoire.

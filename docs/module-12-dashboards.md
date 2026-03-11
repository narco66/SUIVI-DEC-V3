# MODULE 12 - Tableaux de bord

## Objectif
Mettre en place des tableaux de bord multi-niveaux (executif et operationnel) pour piloter la mise en oeuvre des decisions avec KPI, tendances et visualisations interactives.

## Regles metier
- Acces conditionne par permissions:
  - `dashboard.view.executive`
  - `dashboard.view.operational`
- Utilisateur sans ces droits: acces refuse (403).
- Vue executive:
  - repartition des decisions par statut
  - repartition des validations
- Vue operationnelle:
  - repartition des suivis operationnels
  - alertes critiques et volume documentaire actif
- Tendances mensuelles sur 6 mois:
  - decisions
  - validations
  - suivis operationnels

## Schema de donnees
- Exploitation analytique des tables existantes:
  - `decisions`
  - `operational_updates`
  - `validation_requests`
  - `documents`

## Fichiers crees/modifies
- `app/Http/Controllers/DashboardController.php`
- `resources/views/dashboard.blade.php`
- `resources/views/layouts/app.blade.php`
- `resources/js/app.js`
- `tests/Feature/DashboardModuleTest.php`

## Integration
- Le tableau de bord principal `/dashboard` devient un cockpit decisionnel.
- Graphiques avec Chart.js et ApexCharts (charges via Vite).
- Scripts de graphiques injectes via `@push('scripts')` et `@stack('scripts')`.

## Tests prevus
- Refus d'acces sans permission dashboard.
- Affichage vue executive pour profil `presidence`.
- Affichage vue operationnelle pour profil `administrateur-metier`.

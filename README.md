# SUIVI-DEC V3 - CEEAC
Application Laravel 12 pour le suivi institutionnel de la mise en oeuvre des decisions communautaires de la CEEAC.

## Stack technique
- PHP 8.2+
- Laravel 12
- MySQL 8+ (SQLite pour tests)
- Blade + Bootstrap 5 + Alpine.js
- Chart.js + ApexCharts
- Spatie Permission
- Laravel Excel
- DomPDF
- Notifications + Jobs + Policies + FormRequests
- Audit trail natif

## Demarrage rapide
1. Installer les dependances:
```bash
composer install
npm install
```
2. Configurer l'environnement:
```bash
cp .env.example .env
php artisan key:generate
```
3. Configurer la base MySQL dans `.env` puis lancer:
```bash
php artisan migrate
php artisan db:seed
```
4. Construire les assets:
```bash
npm run build
```
5. Lancer l'application:
```bash
php artisan serve
```

## Comptes et donnees
- Super admin seed:
  - email: `admin@ceeac.int`
  - mot de passe: `Password@1234`
- Donnees de demonstration optionnelles:
  - definir `APP_DEMO_DATA=true` puis relancer `php artisan db:seed`

## Qualite logicielle
- Executer les tests:
```bash
php artisan test
```
- Linter PHP:
```bash
php -l app/Http/Controllers/DashboardController.php
```

## Documentation
Voir l'index global:
- [docs/INDEX.md](docs/INDEX.md)

## Securite
- Headers de securite
- Rotation de mot de passe
- RBAC granulaire
- Validation d'entrees via FormRequests
- Journalisation d'audit centralisee

## Licence
Projet interne CEEAC.

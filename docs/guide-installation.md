# Guide Installation

## Prerequis
- PHP 8.2+
- Composer 2+
- Node.js 22+
- MySQL 8+
- Extensions PHP usuelles Laravel (`mbstring`, `openssl`, `pdo_mysql`, `json`, `fileinfo`, `xml`, `curl`)

## Installation locale
1. Cloner le projet et entrer dans le dossier.
2. Installer:
```bash
composer install
npm install
```
3. Configurer l'environnement:
```bash
cp .env.example .env
php artisan key:generate
```
4. Configurer `.env`:
- `APP_ENV=local`
- `APP_DEBUG=true`
- `APP_URL=http://localhost`
- `DB_CONNECTION=mysql`
- `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- `QUEUE_CONNECTION=database`
- `SESSION_DRIVER=database`
5. Initialiser la base:
```bash
php artisan migrate
php artisan db:seed
```
6. Compiler les assets:
```bash
npm run build
```
7. Lancer:
```bash
php artisan serve
```

## Donnees de demonstration
- Option 1:
```bash
php artisan db:seed --class=DemoDataSeeder
```
- Option 2:
  - mettre `APP_DEMO_DATA=true` dans `.env`
  - relancer `php artisan db:seed`

## Verifications post-installation
- `php artisan about`
- `php artisan route:list`
- `php artisan test`

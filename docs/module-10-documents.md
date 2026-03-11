# MODULE 10 - Documents

## Objectif
Fournir un coffre documentaire institutionnel securise, rattache aux objets metier, avec gestion de version, classification, telechargement controle et audit.

## Regles metier
- Un document est rattache a une entite polymorphe: `Decision`, `OperationalUpdate`, `CommunitySession`, `ActionPlan`.
- Upload obligatoire a la creation, optionnel en mise a jour.
- Classification geree: `public`, `internal`, `confidential`, `secret`.
- Statuts documentaire: `draft`, `active`, `archived`, `rejected`.
- Les documents `secret` ne sont telechargeables que par `document.manage`.
- Permissions:
  - `document.manage` pour CRUD
  - `document.read` pour consultation/telechargement selon policy
- Stockage prive via disk `local` (`storage/app/private`) pour limiter l'exposition web.

## Schema de donnees
- Table `documents`:
  - cible: `documentable_type`, `documentable_id`
  - metadonnees: `title`, `reference`, `classification`, `status`, `version`, `description`
  - fichier: `original_name`, `storage_path`, `mime_type`, `size_bytes`, `checksum_sha256`
  - traces: `uploaded_by`, `validated_by`, `validated_at`, `timestamps`, `softDeletes`

## Fichiers crees/modifies
- `database/migrations/2026_03_10_210000_create_documents_table.php`
- `app/Models/Document.php`
- `app/Policies/DocumentPolicy.php`
- `app/Http/Requests/Admin/StoreDocumentRequest.php`
- `app/Http/Requests/Admin/UpdateDocumentRequest.php`
- `app/Http/Controllers/Admin/DocumentController.php`
- `resources/views/admin/documents/index.blade.php`
- `resources/views/admin/documents/create.blade.php`
- `resources/views/admin/documents/edit.blade.php`
- `resources/views/admin/documents/partials/form.blade.php`
- `app/Models/Decision.php`
- `app/Models/OperationalUpdate.php`
- `app/Models/CommunitySession.php`
- `app/Models/ActionPlan.php`
- `app/Providers/AppServiceProvider.php`
- `routes/web.php`
- `resources/views/layouts/app.blade.php`
- `database/seeders/RbacSeeder.php`
- `tests/Feature/Admin/DocumentManagementTest.php`

## Integration
- Module admin accessible via `/admin/documents`.
- Route de telechargement securise: `/admin/documents/{document}/download`.
- Controle d'acces par `DocumentPolicy` et permissions Spatie.
- Metadonnees de controle d'integrite SHA-256 enregistrees a l'upload.

## Tests prevus
- Refus d'acces pour utilisateur sans droits documentaires.
- Upload document sur une decision avec persistance fichier.
- Telechargement autorise pour profil lecteur sur document non secret.

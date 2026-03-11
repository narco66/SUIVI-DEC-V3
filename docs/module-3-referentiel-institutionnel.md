# MODULE 3 - Referentiel institutionnel

## Objectif
Centraliser les metadonnees institutionnelles (Etats membres, institutions, departements, directions, organes) pour supporter tous les modules metier.

## Regles metier
- L'administration du referentiel est reservee aux profils ayant `reference.manage`.
- Les codes metier sont uniques (`code_iso`, `code`).
- Les structures sont hierarchiques: institution -> departement -> direction.
- Les organes peuvent etre arborescents via `parent_id`.

## Schema de donnees
- `countries`: etats membres CEEAC.
- `institutions`: entites institutionnelles rattachees a un pays.
- `departments`: rattaches a une institution et optionnellement a un commissaire.
- `directions`: rattachees a un departement et optionnellement a un directeur.
- `organs`: organes decisionnels avec auto-reference parent/enfant.
- `users`: foreign keys vers ces tables (country/institution/department/direction).

## Integration
- CRUD admin pour chaque entite dans `/admin/*`.
- Liaison du formulaire utilisateur avec selections institutionnelles.
- Seeder `ReferentialSeeder` avec base Etats membres CEEAC + Commission CEEAC.
- Permission `reference.manage` ajoutee au RBAC.

## Tests prevus
- Acces refuse sans permission `reference.manage`.
- Creation d'un pays et d'une institution rattachee.
- Integrite des liens foreign keys.

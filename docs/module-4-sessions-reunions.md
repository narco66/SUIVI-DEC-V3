# MODULE 4 - Sessions et reunions

## Objectif
Numeriser le cycle de vie des sessions statutaires CEEAC (preparation, tenue, cloture) pour servir de point d'entree aux decisions communautaires.

## Regles metier
- Une session est rattachee a un organe institutionnel.
- Le code session est unique.
- Les statuts autorises sont: `draft`, `planned`, `held`, `closed`, `cancelled`.
- `date_end` doit etre superieure ou egale a `date_start`.
- Seuls les profils `session.manage` administrent les sessions.

## Schema de donnees
- `sessions`:
  - FK `organ_id`, FK `created_by`
  - metadonnees: `code`, `type`, `title`, `location`
  - calendrier: `date_start`, `date_end`
  - workflow: `status`
  - contenu: `agenda`, `notes`, `minutes_document_path`

## Integration
- Modele `CommunitySession` (table `sessions`) avec enum `SessionStatus`.
- CRUD admin sous `/admin/sessions`.
- Liaison Eloquent: `CommunitySession->organ`, `Organ->sessions`.
- Permission RBAC `session.manage` ajoutee au seeding.

## Tests prevus
- Refus acces sans permission `session.manage`.
- Creation session par administrateur metier.
- Validation des contraintes de date et statuts.

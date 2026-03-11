# MODULE 5 - Decisions

## Objectif
Structurer le cycle de vie institutionnel des decisions communautaires, depuis l'enregistrement jusqu'au suivi de progression.

## Regles metier
- Une decision est rattachee a une session institutionnelle.
- Le code de decision est unique.
- Typologie obligatoire (`decision_types`).
- Priorite obligatoire (1-4).
- Statut controle (`draft`, `active`, `in_progress`, `validated`, `closed`, `cancelled`).
- Gestion reservee aux profils `decision.manage`.

## Schema de donnees
- `decision_types`
- `decision_categories`
- `domains` (hierarchique via `parent_id`)
- `decisions`:
  - FK: `session_id`, `type_id`, `category_id`, `domain_id`, `institution_id`, `created_by`
  - champs metier: `code`, `title`, `summary`, `description`, `legal_basis`, `priority`, `status`, `date_adoption`, `date_echeance`, `progress_rate`

## Integration
- CRUD admin des decisions sous `/admin/decisions`.
- Rattachement aux sessions module 4.
- Seeders de referentiel decisions (types/categories/domaines).
- Navigation admin enrichie avec entree `Decisions`.

## Tests prevus
- Refus d'acces sans `decision.manage`.
- Creation de decision par administrateur metier.
- Validation des references (session/type) et statut.

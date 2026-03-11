# MODULE 6 - Planification

## Objectif
Structurer la mise en oeuvre des decisions en cascade: plan d'action -> axes -> actions -> activites -> jalons/livrables.

## Regles metier
- Un seul plan d'action par decision (`action_plans.decision_id` unique).
- Les codes des axes/actions/activites sont uniques.
- Statuts controles par niveau de planification.
- Les echeances de fin doivent etre >= date debut.
- Administration reservee aux profils `planning.manage`.

## Schema de donnees
- `action_plans`
- `strategic_axes`
- `actions`
- `activities`
- `milestones`
- `deliverables`

## Integration
- CRUD admin complet sous `/admin` pour chaque entite.
- Navigation planification centralisee dans `admin/planning/_nav`.
- Relations Eloquent completees jusqu'au niveau livrable.
- Permission RBAC `planning.manage` ajoutee.

## Tests prevus
- Refus d'acces sans permission planning.
- Creation d'un plan d'action.
- Creation d'un axe rattache au plan.

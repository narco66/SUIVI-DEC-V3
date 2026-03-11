# MODULE 7 - Affectations

## Objectif
Attribuer explicitement les responsabilites d'execution et de suivi aux acteurs institutionnels sur les entites metier.

## Regles metier
- Une affectation cible une entite polymorphe: session, decision, action, activite.
- Chaque affectation reference un utilisateur responsable.
- Type d'affectation controle: `pilot`, `owner`, `contributor`, `validator`, `observer`.
- Fenetre temporelle optionnelle (`start_date`, `end_date`) avec coherence de date.
- Acces reserve a la permission `assignment.manage`.

## Schema de donnees
- `actor_assignments`:
  - polymorphisme: `assignable_type`, `assignable_id`
  - references: `user_id`, `institution_id`, `country_id`, `created_by`
  - metier: `type`, `start_date`, `end_date`, `notes`

## Integration
- CRUD admin sous `/admin/assignments`.
- Relations morphMany ajoutees sur `CommunitySession`, `Decision`, `PlanAction`, `Activity`.
- Permission RBAC `assignment.manage` ajoutee au seeding.
- Formulaire dynamique Alpine.js pour choisir le type d'entite et l'entite cible.

## Tests prevus
- Interdiction d'acces sans `assignment.manage`.
- Creation d'une affectation sur une session.
- Verification des FK et du morphisme.

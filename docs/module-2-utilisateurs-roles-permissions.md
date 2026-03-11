# MODULE 2 - Utilisateurs / roles / permissions

## Objectif
Mettre en place l'administration des comptes utilisateurs et la gouvernance RBAC (roles/permissions) avec controles d'acces.

## Regles metier
- Seuls les profils autorises (`users.manage`) administrent les utilisateurs.
- Un utilisateur ne peut pas se supprimer lui-meme.
- L'affectation des roles est immediate et tracable.
- La matrice role-permission est modifiable uniquement par les profils `roles.manage`.

## Schema de donnees
- `users` (compte, statut, meta securite)
- `roles`, `permissions`, `model_has_roles`, `role_has_permissions`
- `audit_logs` (mise a jour automatique via trait de traçabilite)

## Integration
- Policy `UserPolicy` pour controles d'autorisation.
- CRUD utilisateurs via `Admin\UserController`.
- Gestion RBAC via `Admin\RolePermissionController`.
- Routes admin protegees par `auth + verified + password.rotation`.

## Tests prevus
- Interdiction acces admin users sans permission.
- Acces admin users pour super-admin.
- Creation utilisateur avec role.
- Blocage page roles sans `roles.manage`.
- Mise a jour permissions d'un role.

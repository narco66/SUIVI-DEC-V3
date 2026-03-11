# PHASE 0 - Analyse experte du dossier SUIVI-DEC v2.0

## 1. Synthese metier
- Finalite: pilotage institutionnel de bout en bout des decisions communautaires CEEAC.
- Enjeu principal: passage d'un suivi manuel fragmente vers un SI centralise, traçable et auditable.
- Processus coeur: sessions -> decisions -> planification -> execution -> validation -> reporting.
- Gouvernance: pilotage multi-niveau (Presidence, Commissaires, Directions, Points focaux).

## 2. Architecture fonctionnelle cible (14 modules)
1. Authentification et securite institutionnelle.
2. Utilisateurs, roles, permissions (RBAC).
3. Referentiel institutionnel.
4. Sessions et reunions.
5. Decisions.
6. Planification.
7. Affectations.
8. Suivi operationnel.
9. Validations hierarchiques.
10. Documents.
11. Notifications.
12. Tableaux de bord multi-niveaux.
13. Rapports institutionnels (PDF/Excel/CSV).
14. Administration et audit.

## 3. Architecture technique cible
- Framework: Laravel 12, PHP 8.2+, MySQL 8+.
- UI: Blade + Bootstrap 5 + Alpine.js.
- Data viz: Chart.js + ApexCharts.
- Couches: Controller -> Service -> Policy/FormRequest -> Model -> Persistence.
- Securite: CSRF, headers OWASP, rate limiting, politique mot de passe, RBAC Spatie.
- Traçabilite: audit_logs, request_id, journaux applicatifs.
- Async: Jobs/queues pour notifications et exports lourds.

## 4. MCD / MLD de reference (domaines)
- Referentiel: institutions, departments, directions, countries, organs, users.
- Decisionnel: sessions, decisions, decision_types, decision_categories, domains.
- Planification: action_plans, strategic_axes, actions, activities, milestones, deliverables.
- Suivi: progress_updates, validations, actor_assignments, documents, notifications, audit_logs.

## 5. Liste des tables cibles (globale)
- Core technique: users, app_sessions, cache, jobs, failed_jobs, job_batches, personal_access_tokens.
- RBAC: roles, permissions, model_has_roles, model_has_permissions, role_has_permissions.
- Socle transversal: audit_logs, system_settings.
- Metier (modules suivants): institutions, departments, directions, countries, organs, sessions, decisions, decision_types, decision_categories, domains, action_plans, strategic_axes, actions, activities, milestones, deliverables, progress_updates, validations, actor_assignments, documents, notifications.

## 6. Roles institutionnels de reference
- super-admin
- administrateur-metier
- presidence
- vice-presidence
- commissaire
- secretaire-general
- directeur-technique
- responsable-action
- validateur
- point-focal-etat
- lecteur-audit

## 7. Matrice permissions de base (noyau)
- security.manage
- users.manage
- roles.manage
- permissions.manage
- settings.manage
- audit.read
- audit.export
- dashboard.view.executive
- dashboard.view.operational
- report.generate

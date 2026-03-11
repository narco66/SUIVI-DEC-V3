# Guide Securite

## Controles actifs
- Authentification Laravel + verification email.
- RBAC granulaire via Spatie Permission.
- Rotation periodique des mots de passe.
- Middleware headers de securite.
- FormRequests sur flux sensibles.
- Policies sur ressources critiques (documents, validations).
- Audit trail centralise (`audit_logs`).
- Stockage documentaire prive (`storage/app/private`).

## Bonnes pratiques de production
- `APP_ENV=production`
- `APP_DEBUG=false`
- `FORCE_HTTPS=true`
- Secrets hors depot (variables d'environnement/coffre-fort)
- Rotation periodique des credentials DB/SMTP
- Restriction IP sur interfaces d'administration si possible
- Sauvegardes chiffrees et testees

## Gouvernance des permissions
- Roles metier:
  - `super-admin`
  - `administrateur-metier`
  - `commissaire`
  - `presidence`
  - `lecteur-audit`
- Revue trimestrielle:
  - comptes inactifs
  - permissions excessives
  - traces d'acces anormales

## Journalisation et conformite
- Tous les evenements metier critiques sont traces.
- Les exports (reporting/audit) sont journalises.
- Conserver les traces selon la politique interne CEEAC.

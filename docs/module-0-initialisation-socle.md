# MODULE 0 - Initialisation et socle

## Objectif
Poser un socle Laravel 12 industriel, securise et extensible pour les modules metier SUIVI-DEC.

## Regles metier du module
- Toute action sensible doit etre tracable (audit trail).
- Les acces sont prepares pour RBAC Spatie avec granularite fine.
- Les sessions techniques applicatives ne doivent pas entrer en conflit avec les sessions metier (reunions).
- Le systeme doit appliquer des en-tetes de securite OWASP par defaut.
- Le mot de passe suit une politique stricte (longueur, complexite, compromission).

## Schema de donnees (module 0)
- `users`: extension des attributs de gouvernance (code, rattachements, statut, traces de connexion).
- `app_sessions`: stockage session technique Laravel.
- `audit_logs`: journal d'audit transversal.
- `system_settings`: parametres globaux.
- `roles`, `permissions`, pivots: RBAC Spatie.

## Integration
- Middleware globaux: request context + security headers.
- AppServiceProvider: bootstrap pagination Bootstrap 5, rate limiting login, politique mot de passe, hooks audit login/logout/echec.
- Services: `AuditLogger` reutilisable par les modules suivants.
- UI socle: layout Blade Bootstrap, page d'accueil de verification du socle.

## Tests prioritaires
- Disponibilite de la page d'accueil.
- Presence des en-tetes de securite.
- Ecriture d'un audit log par service.

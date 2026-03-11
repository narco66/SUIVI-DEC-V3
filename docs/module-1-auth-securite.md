# MODULE 1 - Authentification et securite

## Objectif
Mettre en oeuvre une authentification institutionnelle robuste avec verification email, controle d'acces initial et rotation des mots de passe.

## Regles metier
- Connexion securisee avec limitation des tentatives.
- Compte inactif interdit de connexion.
- Verification email requise avant acces au dashboard.
- Rotation mot de passe obligatoire selon politique (`PASSWORD_ROTATION_DAYS`).
- Tracabilite des connexions/deconnexions/echecs via audit.

## Schema de donnees impacte
- `users`: `is_active`, `must_change_password`, `password_changed_at`, `last_login_at`.
- `app_sessions`: sessions applicatives.
- `audit_logs`: journal des actions de securite.
- `password_reset_tokens`: reset mot de passe.

## Integration
- Routes auth dediees dans `routes/auth.php`.
- Middleware `password.rotation` applique au dashboard.
- Controleurs Auth + FormRequests pour validation stricte.
- Vues Blade Bootstrap pour login/register/forgot/reset/verify/password expired.

## Tests prevus
- Ecran login/inscription disponible.
- Auth utilisateur actif OK.
- Refus connexion utilisateur inactif.
- Redirection rotation mot de passe si expire.
- Mise a jour mot de passe expire fonctionnelle.

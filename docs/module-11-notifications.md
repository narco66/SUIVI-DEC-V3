# MODULE 11 - Notifications

## Objectif
Fournir un systeme de notification institutionnel natif, parametrable par utilisateur, avec centre de consultation, marquage lu/non lu et envoi asynchrone des alertes metier.

## Regles metier
- Les notifications sont stockees en base (`notifications`) et peuvent etre diffusees en `mail`.
- Chaque utilisateur dispose de preferences par type d'evenement et par canal.
- Les alertes de suivi operationnel sont declenchees automatiquement pour les statuts critiques (`at_risk`, `blocked`) via `Job`.
- Les notifications du circuit de validation respectent les preferences utilisateur.
- Permissions:
  - `notification.read`: consultation centre + marquage lu
  - `notification.manage`: gestion des preferences

## Schema de donnees
- `notifications` (Laravel)
- `notification_preferences`:
  - `user_id`
  - flags bool par famille d'evenement et canal:
    - `validation_submitted_{database|mail}`
    - `validation_final_{database|mail}`
    - `operational_alert_{database|mail}`
    - `decision_update_{database|mail}`
    - `system_{database|mail}`

## Fichiers crees/modifies
- `database/migrations/2026_03_10_211000_create_notification_preferences_table.php`
- `app/Models/NotificationPreference.php`
- `app/Services/Notifications/NotificationDispatcher.php`
- `app/Notifications/ValidationWorkflowNotification.php`
- `app/Notifications/OperationalUpdateAlertNotification.php`
- `app/Jobs/DispatchOperationalUpdateAlertJob.php`
- `app/Http/Controllers/Admin/NotificationCenterController.php`
- `app/Http/Controllers/Admin/NotificationPreferenceController.php`
- `app/Http/Requests/Admin/UpdateNotificationPreferenceRequest.php`
- `app/Http/Controllers/Admin/OperationalUpdateController.php`
- `app/Http/Controllers/Admin/ValidationRequestController.php`
- `app/Models/User.php`
- `routes/web.php`
- `resources/views/layouts/app.blade.php`
- `resources/views/admin/notifications/index.blade.php`
- `resources/views/admin/notifications/preferences.blade.php`
- `database/seeders/RbacSeeder.php`
- `tests/Feature/Admin/NotificationModuleTest.php`

## Integration
- Centre de notifications:
  - `GET /admin/notifications`
  - `PATCH /admin/notifications/{notification}/read`
  - `PATCH /admin/notifications/read-all`
- Parametres:
  - `GET /admin/notification-preferences`
  - `PUT /admin/notification-preferences`
- Envoi asynchrone:
  - `DispatchOperationalUpdateAlertJob` declenche depuis le module de suivi operationnel.

## Tests prevus
- Acces centre de notifications + marquage lu.
- Mise a jour des preferences de notification.
- Declenchement du job d'alerte sur suivi operationnel critique.

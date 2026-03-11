<?php

namespace App\Services\Notifications;

use App\Models\NotificationPreference;
use App\Models\User;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection;

class NotificationDispatcher
{
    /**
     * @param Collection<int, User> $users
     * @param callable(array<string>): Notification $notificationFactory
     */
    public function notifyUsers(Collection $users, string $eventType, callable $notificationFactory): void
    {
        $users
            ->unique('id')
            ->each(function (User $user) use ($eventType, $notificationFactory): void {
                $channels = $this->resolveChannels($user, $eventType);
                if ($channels === []) {
                    return;
                }

                $user->notify($notificationFactory($channels));
            });
    }

    /**
     * @return array<string>
     */
    public function resolveChannels(User $user, string $eventType): array
    {
        $preference = $user->notificationPreference
            ?? NotificationPreference::query()->firstOrCreate(['user_id' => $user->id]);

        $prefix = $this->eventPrefix($eventType);
        $channels = [];

        if ((bool) ($preference->{$prefix.'_database'} ?? true)) {
            $channels[] = 'database';
        }

        if ((bool) ($preference->{$prefix.'_mail'} ?? false)) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    private function eventPrefix(string $eventType): string
    {
        return match ($eventType) {
            'validation_submitted' => 'validation_submitted',
            'validation_final' => 'validation_final',
            'operational_alert' => 'operational_alert',
            'decision_update' => 'decision_update',
            default => 'system',
        };
    }
}

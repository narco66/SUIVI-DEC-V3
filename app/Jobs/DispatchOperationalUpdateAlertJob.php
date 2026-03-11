<?php

namespace App\Jobs;

use App\Models\OperationalUpdate;
use App\Models\User;
use App\Notifications\OperationalUpdateAlertNotification;
use App\Services\Notifications\NotificationDispatcher;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Collection;

class DispatchOperationalUpdateAlertJob implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly int $operationalUpdateId)
    {
    }

    public function handle(NotificationDispatcher $dispatcher): void
    {
        $update = OperationalUpdate::query()
            ->with(['assignment.user', 'reporter'])
            ->find($this->operationalUpdateId);

        if (! $update || ! in_array($update->status, ['at_risk', 'blocked'], true)) {
            return;
        }

        $users = new Collection();

        if ($update->assignment?->user) {
            $users->push($update->assignment->user);
        }

        if ($update->reporter) {
            $users->push($update->reporter);
        }

        User::role('commissaire')->get()->each(fn (User $user) => $users->push($user));

        $dispatcher->notifyUsers($users, 'operational_alert', function (array $channels) use ($update) {
            return new OperationalUpdateAlertNotification($update, $channels);
        });
    }
}

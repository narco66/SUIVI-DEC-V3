<?php

namespace App\Notifications;

use App\Models\OperationalUpdate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OperationalUpdateAlertNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly OperationalUpdate $operationalUpdate,
        private readonly array $channels = ['database']
    ) {
    }

    public function via(object $notifiable): array
    {
        return $this->channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject('Alerte de suivi operationnel')
            ->line('Un suivi operationnel critique a ete signale.')
            ->line('Suivi #'.$this->operationalUpdate->id.' - Statut: '.$this->operationalUpdate->status);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'event_type' => 'operational_alert',
            'operational_update_id' => $this->operationalUpdate->id,
            'status' => $this->operationalUpdate->status,
            'progress_rate' => $this->operationalUpdate->progress_rate,
            'message' => 'Alerte sur suivi operationnel #'.$this->operationalUpdate->id,
        ];
    }
}

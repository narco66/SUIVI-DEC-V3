<?php

namespace App\Notifications;

use App\Models\ValidationRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ValidationWorkflowNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly ValidationRequest $validationRequest,
        private readonly string $eventType,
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
            ->subject('Circuit de validation')
            ->line($this->notificationMessage())
            ->line('Reference: Validation #'.$this->validationRequest->id);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'event_type' => $this->eventType,
            'validation_request_id' => $this->validationRequest->id,
            'status' => $this->validationRequest->status,
            'message' => $this->notificationMessage(),
        ];
    }

    private function notificationMessage(): string
    {
        return match ($this->eventType) {
            'validation_submitted' => 'Une demande de validation est soumise a votre niveau.',
            'validation_final' => 'Une demande de validation a ete finalisee.',
            default => 'Mise a jour du circuit de validation.',
        };
    }
}

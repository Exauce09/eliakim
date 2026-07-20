<?php

namespace App\Notifications;

use App\Models\Application;
use App\Models\ApplicationStatus;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationStatusChangedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Application $application,
        public ApplicationStatus $newStatus
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Changement de statut — '.$this->application->candidate->full_name)
            ->greeting('Bonjour '.$notifiable->name.',')
            ->line('Le statut de la candidature a été mis à jour.')
            ->line('Candidat : '.$this->application->candidate->full_name)
            ->line('Nouveau statut : '.$this->newStatus->name)
            ->action('Voir la candidature', url('/applications/'.$this->application->id));
    }
}

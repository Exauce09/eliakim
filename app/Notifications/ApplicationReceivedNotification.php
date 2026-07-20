<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationReceivedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Application $application) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Nouvelle candidature reçue')
            ->greeting('Bonjour '.$notifiable->name.',')
            ->line('Une nouvelle candidature a été enregistrée.')
            ->line('Candidat : '.$this->application->candidate->full_name)
            ->line('Offre : '.$this->application->jobPosting->title)
            ->action('Voir la candidature', url('/applications/'.$this->application->id));
    }
}

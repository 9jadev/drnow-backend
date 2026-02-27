<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class WelcomeUserToDrNow extends Notification
{
    use Queueable;

    public string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Welcome to DrNow – Your Trusted AI Health Companion')
            ->view('emails.welcome_to_drnow', [
                'name' => $this->name,
                'chatUrl' => url('/chat'),
            ]);
    }

    public function toArray(object $notifiable): array
    {
        return [];
    }
}

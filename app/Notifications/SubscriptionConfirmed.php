<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class SubscriptionConfirmed extends Notification
{
    use Queueable;

    protected $planName, $amount, $duration, $startDate, $renewal;

    public function __construct($planName, $amount, $duration, $startDate, $renewal)
    {
        $this->planName = $planName;
        $this->amount = $amount;
        $this->duration = $duration;
        $this->startDate = $startDate;
        $this->renewal = $renewal;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('✅ Subscription Confirmed – DrNow')
            ->view('emails.subscription_confirmed', [
                'user' => $notifiable,
                'plan_name' => $this->planName,
                'amount' => $this->amount,
                'duration' => $this->duration,
                'start_date' => $this->startDate,
                'renewal' => $this->renewal,
            ]);
    }
}

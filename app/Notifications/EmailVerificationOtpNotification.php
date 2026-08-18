<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EmailVerificationOtpNotification extends Notification
{
    use Queueable;

    public function __construct(public readonly string $code) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your HealthClick email verification code')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Use this one-time code to verify your HealthClick email address:')
            ->line($this->code)
            ->line('Make sure you save the code since it will expires in a couple of minutes. Never share it with anyone.')
            ->line('If you did not create this account, you can ignore this email.');
    }
}

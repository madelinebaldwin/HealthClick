<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPassword
{
    use Queueable;

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Reset Your HealthClick Password')
            ->greeting('Hello!')
            ->line('We received a request to reset the password for your HealthClick account.')
            ->line('If you made this request, please click the button below to create a new password.')
            ->action('Reset Password', url(route('password.reset', [
                'token' => $this->token,
                'email' => $notifiable->email,
            ], false)))
            ->line('This password reset link will expire in 60 minutes.')
            ->line('If you did not request a password reset, no changes will be made to your account.')
            ->salutation('Thank you,' . "\n" . 'HealthClick Healthcare Center');
    }
}
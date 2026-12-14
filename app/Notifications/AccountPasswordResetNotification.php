<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountPasswordResetNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $password,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('mail.password_reset.subject', ['app' => config('app.name')]))
            ->markdown('emails.account.password-reset', [
                'name' => $notifiable->employee?->full_name ?? $notifiable->name,
                'email' => $notifiable->email,
                'password' => $this->password,
                'url' => route('login'),
            ]);
    }
}

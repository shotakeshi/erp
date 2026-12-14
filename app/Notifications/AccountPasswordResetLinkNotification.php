<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountPasswordResetLinkNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $token,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $email = $notifiable->getEmailForPasswordReset();
        $broker = config('auth.defaults.passwords');

        return (new MailMessage)
            ->subject(__('mail.password_reset_link.subject', ['app' => config('app.name')]))
            ->markdown('emails.account.password-reset-link', [
                'name' => $notifiable->employee?->full_name ?? $notifiable->name,
                'email' => $email,
                'url' => route('password.reset', ['token' => $this->token, 'email' => $email]),
                'expireMinutes' => config("auth.passwords.{$broker}.expire"),
            ]);
    }
}

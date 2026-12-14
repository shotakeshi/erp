<?php

namespace App\Notifications;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountActivationNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(private readonly string $token)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $url = route('account.activate', [
            'token' => $this->token,
        ]);

        $expiresAt = $notifiable->activation_expires_at
            ? Carbon::parse($notifiable->activation_expires_at)->format('H:i d/m/Y')
            : null;

        return (new MailMessage)
            ->subject(__('mail.account_activation.subject', ['app' => config('app.name')]))
            ->markdown('emails.account.activation', [
                'name' => $notifiable->employee?->full_name ?? $notifiable->name,
                'email' => $notifiable->email,
                'url' => $url,
                'expiresAt' => $expiresAt,
            ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}

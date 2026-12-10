<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class ChatWorkChannel
{
    public function send(object $notifiable, Notification $notification): void
    {
        $config = config('notifications.chatwork');
        if (! $config['enabled']) {
            return;
        }

        $roomId = $notifiable->routeNotificationFor(self::class, $notification);
        if (blank($roomId) || blank($config['api_token'])) {
            throw new RuntimeException('ChatWork room or API token is not configured.');
        }

        $response = Http::baseUrl($config['api_url'])
            ->withHeaders(['X-ChatWorkToken' => $config['api_token']])
            ->asForm()
            ->acceptJson()
            ->connectTimeout($config['connect_timeout'])
            ->timeout($config['timeout'])
            ->post("rooms/{$roomId}/messages", [
                'body' => $notification->message($notifiable),
            ])
            ->throw();

        if (blank($response->json('message_id'))) {
            throw new RuntimeException('ChatWork API returned an unexpected response.');
        }
    }

    public static function escape(?string $text): string
    {
        return str_replace(['[', ']'], ['［', '］'], (string) $text);
    }
}
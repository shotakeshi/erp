<?php

namespace App\Notifications;

use App\Models\LeaveApplication;
use App\Notifications\Channels\ChatWorkChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Notifications\Notification;

class LeaveApplicationSubmitted extends Notification implements ShouldQueueAfterCommit
{
    use Queueable;

    /** Bounded retries; each attempt must finish well before queue.retry_after (90s). */
    public int $tries = 3;
    
    public int $timeout = 30;
    
    /** Seconds to wait before the 2nd and 3rd attempt. */
    public array $backoff = [30, 120];

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public LeaveApplication $application,
        public string $roomId,
    ){}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [ChatWorkChannel::class];
    }

    public function message($notifiable): string
    {
        return 'Có đơn nghỉ phép cần phê duyệt.';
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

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

    public $locale = 'vi';

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public LeaveApplication $application,
        public array $recipients = [],
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [ChatWorkChannel::class];
    }

    public function message(object $notifiable): string
    {
        $application = $this->application;

        return $this->mentions()
            .'[info][title]📌 '.__('site.leave_applications.chatwork.submitted_title').'[/title]'
            .implode("\n", [
                '👤 '.__('site.leave_applications.employee').': '.ChatWorkChannel::escape($application->employee->employee_id_full_name),
                '🏢 '.__('site.leave_applications.team').': '.ChatWorkChannel::escape($application->team?->name ?? '-'),
                '🗂 '.__('site.leave_applications.leave_type').': '.ChatWorkChannel::escape($application->leaveType->name),
                '📅 '.__('site.leave_applications.period').': '.$this->period(),
                '📝 '.__('site.leave_applications.reason').': '.ChatWorkChannel::escape($application->reason),
            ])
            .'[hr]'
            .implode("\n", [
                '⏳ '.__('site.leave_applications.status').': '.__('site.leave_applications.statuses.pending'),
                '🔗 '.__('site.leave_applications.chatwork.view').': '.route('leave-applications.show', $application),
            ])
            .'[/info]';
    }

    private function mentions(): string
    {
        return collect($this->recipients)
            // Names come from config (trusted), kept as-is so labels like [HCM] display unchanged.
            ->map(fn (array $recipient): string => "[To:{$recipient['account_id']}] {$recipient['name']}\n")
            ->implode('');
    }

    private function period(): string
    {
        $application = $this->application;
        $days = (float) $application->days;

        $dates = $application->start_date->isSameDay($application->end_date)
            ? $application->start_date->format('d/m/Y')
            : $application->start_date->format('d/m/Y').' → '.$application->end_date->format('d/m/Y');

        $details = trans_choice('site.leave_applications.days_count', $days, ['count' => $days]);

        if ($application->is_half_day) {
            $details .= ', '.__('site.leave_applications.'.$application->half_day_session);
        }

        return "{$dates} ({$details})";
    }
}

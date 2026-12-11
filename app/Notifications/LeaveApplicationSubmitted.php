<?php

namespace App\Notifications;

use App\Models\LeaveApplication;
use App\Notifications\Channels\ChatWorkChannel;
use App\Notifications\Concerns\FormatsLeavePeriod;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Notifications\Notification;

class LeaveApplicationSubmitted extends Notification implements ShouldQueueAfterCommit
{
    use FormatsLeavePeriod;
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
        $manager = $application->employee->reportingManager;

        return ChatWorkChannel::mentions($this->recipients)
            .'[info][title]📌 '.__('site.leave_applications.chatwork.submitted_title').'[/title]'
            .implode("\n", [
                '👤 '.__('site.leave_applications.employee').': '.ChatWorkChannel::escape($application->employee->employee_id_full_name),
                '🏢 '.__('site.leave_applications.team').': '.ChatWorkChannel::escape($application->team?->name ?? '-'),
                '[hr]',
                '📅 '.__('site.leave_applications.period').': '.$this->leavePeriod($application),
                '📝 '.__('site.leave_applications.reason').': '.ChatWorkChannel::escape($application->reason),
            ])
            .'[hr]'
            .implode("\n", [
                '⏳ '.__('site.leave_applications.status').': '.__('site.leave_applications.statuses.pending'),
                '👤 '.__('site.leave_applications.approver', ['name' => $manager?->email . ' | ' .ChatWorkChannel::escape($manager?->full_name)]) ,
                '🔗 '.__('site.leave_applications.chatwork.view').': '.route('leave-applications.show', $application),
            ])
            .'[/info]';
    }
}

<?php

namespace App\Notifications;

use App\Models\LeaveApplication;
use App\Notifications\Channels\ChatWorkChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Notifications\Notification;

/**
 * Queue settings and message lines shared by the ChatWork notifications of one leave application.
 */
abstract class LeaveApplicationNotification extends Notification implements ShouldQueueAfterCommit
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 30;

    public int $backoff = 30;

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

    abstract public function message(object $notifiable): string;

    protected function employeeLine(): string
    {
        return '👤 '.__('site.leave_applications.employee').': '
            .ChatWorkChannel::escape($this->application->employee->employee_id_full_name);
    }

    protected function teamLine(): string
    {
        return '🏢 '.__('site.leave_applications.team').': '
            .ChatWorkChannel::escape($this->application->team?->name ?? '-');
    }

    protected function periodLine(): string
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

        return '📅 '.__('site.leave_applications.period').": {$dates} ({$details})";
    }

    protected function linkLine(): string
    {
        return '🔗 '.__('site.leave_applications.chatwork.view').': '
            .route('leave-applications.show', $this->application);
    }
}

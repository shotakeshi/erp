<?php

namespace App\Notifications;

use App\Models\LeaveApplication;
use App\Notifications\Channels\ChatWorkChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Notifications\Notification;

class LeaveApplicationApproved extends Notification implements ShouldQueueAfterCommit
{
    use Queueable;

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
            .'[info][title]✅ '.__('site.leave_applications.chatwork.approved_title').'[/title]'
            .implode("\n", [
                '👤 '.__('site.leave_applications.employee').': '.ChatWorkChannel::escape($application->employee->employee_id_full_name),
                '🏢 '.__('site.leave_applications.team').': '.ChatWorkChannel::escape($application->team?->name ?? '-'),
                '🗂 '.__('site.leave_applications.leave_type').': '.ChatWorkChannel::escape($application->leaveType->name),
                '📅 '.__('site.leave_applications.period').': '.$this->period(),
            ])
            .'[hr]'
            .implode("\n", [
                '👨‍💼 '.__('site.leave_applications.approver', ['name' => $this->approverName()]),
                '🕒 '.__('site.leave_applications.chatwork.approved_at').': '.$application->approved_at->format('d/m/Y H:i'),
                '🟢 '.__('site.leave_applications.status').': '.__('site.leave_applications.statuses.approved'),
                '🔗 '.__('site.leave_applications.chatwork.view').': '.route('leave-applications.show', $application),
            ])
            .'[/info]';
    }

    /**
     * ChatWork display name from config when the approver is mapped, otherwise the employee name.
     */
    private function approverName(): string
    {
        $approver = $this->application->approver;
        $account = config('notifications.chatwork.accounts')[strtolower($approver->email)] ?? null;

        return $account['name'] ?? ChatWorkChannel::escape($approver->full_name);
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

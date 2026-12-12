<?php

namespace App\Notifications;

use App\Notifications\Channels\ChatWorkChannel;
use Carbon\CarbonImmutable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Str;

class DailyLeaveSummary extends Notification implements ShouldQueue
{
    use Queueable;

    /** Bounded retries; each attempt must finish well before queue.retry_after (90s). */
    public int $tries = 3;

    public int $timeout = 30;

    /** Seconds to wait before the 2nd and 3rd attempt. */
    public int $backoff = 30;

    public $locale = 'vi';

    private const SESSION_ICONS = [
        'full_day' => '🔴',
        'morning' => '🌅',
        'afternoon' => '🌇',
    ];

    public function __construct(
        public CarbonImmutable $date,
        public Collection $applications,
        public array $recipients = [],
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [ChatWorkChannel::class];
    }

    public function message(object $notifiable): string
    {
        $title = '[title]📅 '.__('site.leave_applications.chatwork.daily_summary_title')
            .', '.$this->date->format('d/m/Y').'[/title]';

        if ($this->applications->isEmpty()) {
            return ChatWorkChannel::mentions($this->recipients)
                .'[info]'.$title.'✅ '.__('site.leave_applications.chatwork.daily_summary_empty').'[/info]';
        }

        $teams = $this->applications
            ->groupBy('team_id')
            ->sortBy(fn (Collection $applications): array => [
                $applications->first()->team === null,
                $applications->first()->team?->name,
            ])
            ->map(fn (Collection $applications): string => $this->teamBlock($applications))
            ->implode('');

        return ChatWorkChannel::mentions($this->recipients)
            .'[info]'.$title.$teams
            .'[hr]📊 '.__('site.leave_applications.chatwork.daily_summary_total', [
                'count' => $this->applications->unique('employee_id')->count()
            ])
            .'[/info]';
    }

    private function teamBlock(Collection $applications): string
    {
        $employees = $applications
            ->groupBy('employee_id')
            ->map(fn (Collection $employeeApplications): array => [
                'name' => ChatWorkChannel::escape(
                    $employeeApplications->first()->employee->full_name
                ),
                'session' => $this->leaveSession($employeeApplications),
            ])
            ->sortBy('name');

        return '[info][title]'.__('site.leave_applications.chatwork.daily_summary_team', [
            'team' => ChatWorkChannel::escape($applications->first()->team?->name ?? '-'),
            'count' => $employees->count(),
        ]).'[/title]'
            .$employees->values()->map(
                fn (array $employee, int $index): string => ($index + 1).". {$employee['name']} - "
                    .self::SESSION_ICONS[$employee['session']]
                    .' '.__('site.leave_applications.'.$employee['session'])
            )->implode("\n")
            .'[/info]';
    }

    /**
     * Full day when any application covers the whole day or both half days are taken, otherwise the half-day session.
     */
    private function leaveSession(SupportCollection $employeeApplications): string
    {
        $sessions = $employeeApplications->pluck('half_day_session')->unique();

        if ($employeeApplications->contains('is_half_day', false) || $sessions->count() > 1) {
            return 'full_day';
        }

        return $sessions->first();
    }
}

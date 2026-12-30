<?php

namespace App\Notifications;

use App\Notifications\Channels\ChatWorkChannel;

class LeaveApplicationSubmitted extends LeaveApplicationNotification
{
    public function message(object $notifiable): string
    {
        $application = $this->application;
        $manager = $application->employee->reportingManager;

        return ChatWorkChannel::mentions($this->recipients)
            .'[info][title]📌 '.__('site.leave_applications.chatwork.submitted_title').'[/title]'
            .implode("\n", [
                $this->employeeLine(),
                $this->teamLine(),
                '[hr]',
                $this->periodLine(),
                '📝 '.__('site.leave_applications.reason').': '.ChatWorkChannel::escape($application->reason),
            ])
            .'[hr]'
            .implode("\n", [
                '⏳ '.__('site.leave_applications.status').': '.__('site.leave_applications.statuses.pending'),
                '👤 '.__('site.leave_applications.approver', ['name' => $manager?->email.' | '.ChatWorkChannel::escape($manager?->full_name)]),
                $this->linkLine(),
            ])
            .'[/info]';
    }
}

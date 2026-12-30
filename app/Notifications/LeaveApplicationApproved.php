<?php

namespace App\Notifications;

use App\Notifications\Channels\ChatWorkChannel;

class LeaveApplicationApproved extends LeaveApplicationNotification
{
    public function message(object $notifiable): string
    {
        return ChatWorkChannel::mentions($this->recipients)
            .'[info][title]✅ '.__('site.leave_applications.chatwork.approved_title').'[/title]'
            .implode("\n", [
                $this->employeeLine(),
                $this->teamLine(),
                $this->periodLine(),
            ])
            .'[hr]'
            .implode("\n", [
                '👨‍💼 '.__('site.leave_applications.approver', ['name' => ChatWorkChannel::displayName($this->application->approver)]),
                '🟢 '.__('site.leave_applications.status').': '.__('site.leave_applications.statuses.approved'),
                $this->linkLine(),
            ])
            .'[/info]';
    }
}

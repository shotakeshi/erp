<?php

namespace App\Notifications;

use App\Notifications\Channels\ChatWorkChannel;

class LeaveApplicationCancelled extends LeaveApplicationNotification
{
    public function message(object $notifiable): string
    {
        return ChatWorkChannel::mentions($this->recipients)
            .'[info][title]🚫 '.__('site.leave_applications.chatwork.cancelled_title').'[/title]'
            .implode("\n", [
                $this->employeeLine(),
                $this->teamLine(),
                $this->periodLine(),
            ])
            .'[hr]'
            .implode("\n", [
                '🙋 '.__('site.leave_applications.cancelled_by_label').': '.ChatWorkChannel::displayName($this->application->canceller),
                '⚪ '.__('site.leave_applications.status').': '.__('site.leave_applications.statuses.cancelled'),
                $this->linkLine(),
            ])
            .'[/info]';
    }
}

<?php

namespace App\Notifications;

use App\Notifications\Channels\ChatWorkChannel;

class LeaveApplicationRejected extends LeaveApplicationNotification
{
    public function message(object $notifiable): string
    {
        return ChatWorkChannel::mentions($this->recipients)
            .'[info][title]❌ '.__('site.leave_applications.chatwork.rejected_title').'[/title]'
            .implode("\n", [
                $this->employeeLine(),
                $this->teamLine(),
                $this->periodLine(),
                '📝 '.__('site.leave_applications.rejection_reason').': '.ChatWorkChannel::escape($this->application->rejection_reason),
            ])
            .'[hr]'
            .implode("\n", [
                '👨‍💼 '.__('site.leave_applications.processed_by_label').': '.ChatWorkChannel::displayName($this->application->approver),
                '🔴 '.__('site.leave_applications.status').': '.__('site.leave_applications.statuses.rejected'),
                $this->linkLine(),
            ])
            .'[/info]';
    }
}

<?php

namespace App\Notifications\Concerns;

use App\Models\LeaveApplication;

trait FormatsLeavePeriod
{
    private function leavePeriod(LeaveApplication $application): string
    {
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

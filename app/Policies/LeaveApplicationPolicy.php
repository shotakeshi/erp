<?php

namespace App\Policies;

use App\Enums\LeaveApplicationStatus;
use App\Enums\UserStatus;
use App\Models\LeaveApplication;
use App\Models\User;

class LeaveApplicationPolicy
{
    public function approve(User $user, LeaveApplication $leaveApplication): bool
    {
        $approver = $user->employee;

        if ($user->status !== UserStatus::ACTIVE || $approver === null) {
            return false;
        }

        if ($user->canApproveAllLeave()) {
            return true;
        }

        return $approver->getKey() !== $leaveApplication->employee_id
            && $leaveApplication->employee->reporting_manager_id === $approver->getKey();
    }

    /**
     * Applicants withdraw their own pending application; cancelling an approved one
     * refunds the balance, so it needs the same permission as approving it.
     */
    public function cancel(User $user, LeaveApplication $leaveApplication): bool
    {
        if ($leaveApplication->status === LeaveApplicationStatus::PENDING) {
            return $user->employee?->getKey() === $leaveApplication->employee_id;
        }

        return $this->approve($user, $leaveApplication);
    }
}

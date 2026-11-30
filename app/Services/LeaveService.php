<?php

namespace App\Services;

use App\Enums\LeaveApplicationStatus;
use App\Models\Employee;
use App\Models\LeaveApplication;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class LeaveService extends BaseService
{
    public function approve(LeaveApplication $leaveApplication, User $user): void
    {
        DB::transaction(function () use ($leaveApplication, $user): void {
            $approver = $this->approverFor($user);

            if ($leaveApplication->status != LeaveApplicationStatus::PENDING) {
                $this->fail(__('site.leave_applications.not_pending'));
            }

            $leaveApplication->update([
                'status' => LeaveApplicationStatus::APPROVED,
                'approved_by' => $approver->getKey(),
                'approved_at' => now(),
            ]);
        });
    }

    public function reject(LeaveApplication $leaveApplication, User $user, string $reason): void
    {
        DB::transaction(function () use ($leaveApplication, $user, $reason): void {
            $approver = $this->approverFor($user);

            if ($leaveApplication->status != LeaveApplicationStatus::PENDING) {
                $this->fail(__('site.leave_applications.not_pending'));
            }

            $leaveApplication->update([
                'status' => LeaveApplicationStatus::REJECTED,
                'approved_by' => $approver->getKey(),
                'approved_at' => now(),
                'rejection_reason' => $reason,
            ]);
        });
    }

    public function cancel(LeaveApplication $leaveApplication, User $user): void
    {
        DB::transaction(function () use ($leaveApplication, $user): void {
            $canceller = $this->approverFor($user);

            if (! in_array($leaveApplication->status, [LeaveApplicationStatus::PENDING, LeaveApplicationStatus::APPROVED], true)) {
                $this->fail(__('site.leave_applications.conflicts.not_cancellable'));
            }

            $leaveApplication->update([
                'status' => LeaveApplicationStatus::CANCELLED,
                'cancelled_by' => $canceller->getKey(),
                'cancelled_at' => now(),
            ]);
        });
    }

    private function approverFor(User $user): Employee
    {
        $approver = $user->employee;
        if ($approver === null) {
            $this->fail(__('site.leave_applications.conflicts.approver_not_employee'));
        }

        return $approver;
    }
}

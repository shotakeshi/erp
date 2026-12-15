<?php

namespace App\Policies;

use App\Enums\LeaveApplicationStatus;
use App\Enums\UserStatus;
use App\Models\LeaveApplication;
use App\Models\User;

class LeaveApplicationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('leave_applications.view');
    }

    /**
     * Người dùng được xem các đơn nghỉ phép trong phạm vi dữ liệu được phép truy cập
     * (LeaveApplication::visibleTo())
     * và các đơn đang chờ xử lý mà họ có quyền phê duyệt hoặc từ chối.
     */
    public function view(User $user, LeaveApplication $leaveApplication): bool
    {
        if (! $this->viewAny($user)) {
            return false;
        }

        return LeaveApplication::query()->visibleTo($user)->whereKey($leaveApplication->getKey())->exists()
            || $this->approve($user, $leaveApplication)
            || $this->reject($user, $leaveApplication);
    }

    public function create(User $user): bool
    {
        return $user->can('leave_applications.create');
    }

    public function approve(User $user, LeaveApplication $leaveApplication): bool
    {
        return $user->can('leave_applications.approve') && $this->decides($user, $leaveApplication);
    }

    public function reject(User $user, LeaveApplication $leaveApplication): bool
    {
        return $user->can('leave_applications.reject') && $this->decides($user, $leaveApplication);
    }

    public function cancel(User $user, LeaveApplication $leaveApplication): bool
    {
        if (! $user->can('leave_applications.cancel')) {
            return false;
        }

        return match ($leaveApplication->status) {
            LeaveApplicationStatus::PENDING => $user->employee?->getKey() === $leaveApplication->employee_id,
            LeaveApplicationStatus::APPROVED => $user->canApproveAllLeave(),
            default => false,
        };
    }

    /**
     * có thể duyệt hoặc từ chối đơn đang chờ xử lý của nhân viên báo cáo trực tiếp cho mình,
     * nhưng không được duyệt đơn của chính mình.
     */
    private function decides(User $user, LeaveApplication $leaveApplication): bool
    {
        $approver = $user->employee;
        if ($leaveApplication->status !== LeaveApplicationStatus::PENDING
            || $approver === null
            || $approver->getKey() === $leaveApplication->employee_id) {
            return false;
        }

        return $user->canApproveAllLeave()
            || $leaveApplication->employee->reporting_manager_id === $approver->getKey();
    }
}

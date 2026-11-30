<?php

namespace App\Services;

use App\Enums\LeaveApplicationStatus;
use App\Enums\LeaveTransactionType;
use App\Models\Employee;
use App\Models\LeaveApplication;
use App\Models\LeaveBalance;
use App\Models\LeaveTransaction;
use App\Models\LeaveType;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class LeaveService extends BaseService
{
    private const HALF_DAY = 0.5;
    public function submit(array $leave): LeaveApplication
    {
        return DB::transaction(function () use ($leave): LeaveApplication {
            $employee = Employee::query()->active()->find($leave['employee_id']);
            if ($employee === null) {
                $this->fail(__('site.leave_applications.employee_not_active'));
            }

            $leaveType = LeaveType::query()->active()->find($leave['leave_type_id']);
            if ($leaveType === null) {
                $this->fail(__('site.leave_applications.leave_type_not_active'));
            }

            $halfDaySession = $leave['is_half_day'] ? $leave['half_day_session'] : null;

            if ($leave['is_half_day'] && !$leaveType->allow_half_day) {
                $this->fail(__('site.leave_applications.half_day_not_allowed'));
            }

            $workingDays = $this->countWorkingDays($leave['start_date'], $leave['end_date']);
            if ($workingDays === 0) {
                $this->fail(__('site.leave_applications.no_working_days'));
            }

            if ($this->hasOverlappingApplication($employee, $leave['start_date'], $leave['end_date'], $halfDaySession)) {
                $this->fail(__('site.leave_applications.overlapping_application'));
            }

            return LeaveApplication::create([
                ...$leave,
                'half_day_session' => $halfDaySession,
                'days' => $leave['is_half_day'] ? self::HALF_DAY : $workingDays,
                'status' => LeaveApplicationStatus::PENDING,
            ]);
        });
    }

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
                $this->fail(__('site.leave_applications.not_cancellable'));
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
            $this->fail(__('site.leave_applications.approver_not_employee'));
        }

        return $approver;
    }

    private function countWorkingDays(string $startDate, string $endDate): int
    {
        return collect(CarbonPeriod::create($startDate, $endDate))
            ->filter(fn (Carbon $date): bool => $date->isWeekday())
            ->count();
    }

    /**
     * Pending or approved applications block any overlapping date,
     * except a half day in the other session of the same day.
     */
    private function hasOverlappingApplication(
        Employee $employee,
        string $startDate,
        string $endDate,
        ?string $halfDaySession
    ): bool {
        return LeaveApplication::query()
            ->where('employee_id', $employee->getKey())
            ->whereIn('status', [LeaveApplicationStatus::PENDING, LeaveApplicationStatus::APPROVED])
            ->whereDate('start_date', '<=', $endDate)
            ->whereDate('end_date', '>=', $startDate)
            ->when($halfDaySession !== null, fn (Builder $query) => $query->where(
                fn (Builder $query) => $query->where('is_half_day', false)
                    ->orWhere('half_day_session', $halfDaySession)
            ))
            ->exists();
    }
}

<?php

namespace App\Services;

use App\Enums\LeaveTransactionType;
use App\Models\Employee;
use App\Models\LeaveBalance;
use App\Models\LeaveTransaction;
use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class LeaveBalanceService extends BaseService
{
    /**
     * Record a manual grant, bonus or adjustment in the ledger and apply it to the balance.
     */
    public function adjust(Employee $employee, array $adjustment, User $user): LeaveTransaction
    {
        return DB::transaction(function () use ($employee, $adjustment, $user): LeaveTransaction {
            if (! Employee::query()->active()->whereKey($employee->getKey())->exists()) {
                $this->fail(__('site.leave_balances.employee_not_active'));
            }

            $leaveType = LeaveType::query()->findOrFail($adjustment['leave_type_id']);
            if (! $leaveType->deduct_from_balance) {
                $this->fail(__('site.leave_balances.leave_type_not_deductible'));
            }

            $balance = LeaveBalance::query()
                ->where('employee_id', $employee->getKey())
                ->where('leave_type_id', $leaveType->getKey())
                ->lockForUpdate()
                ->first()
                ?? LeaveBalance::query()->create([
                    'employee_id' => $employee->getKey(),
                    'leave_type_id' => $leaveType->getKey(),
                    'remaining' => 0,
                ]);

            $days = (float) $adjustment['days'];
            $remaining = (float) $balance->remaining;

            if ($remaining + $days < 0) {
                $this->fail(__('site.leave_balances.negative_balance', [
                    'remaining' => $remaining,
                    'days' => abs($days),
                ]));
            }

            $balance->increment('remaining', $days);

            return LeaveTransaction::query()->create([
                'employee_id' => $employee->getKey(),
                'leave_type_id' => $leaveType->getKey(),
                'transaction_type' => LeaveTransactionType::from($adjustment['transaction_type']),
                'days' => $days,
                'note' => $adjustment['note'] ?? null,
                'created_by' => $user->getKey(),
            ]);
        });
    }
}

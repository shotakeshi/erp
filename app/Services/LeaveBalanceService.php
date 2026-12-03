<?php

namespace App\Services;

use App\Enums\ContractType;
use App\Enums\LeaveTransactionType;
use App\Models\Employee;
use App\Models\LeaveBalance;
use App\Models\LeavePolicy;
use App\Models\LeaveTransaction;
use App\Models\LeaveType;
use App\Models\User;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

class LeaveBalanceService extends BaseService
{
    /**
     * Record a manual grant, bonus or adjustment in the ledger and apply it to the balance.
     */
    public function adjust(Employee $employee, array $adjustment, User $user): LeaveTransaction
    {
        return DB::transaction(function () use ($employee, $adjustment, $user): LeaveTransaction {
            if (! Employee::active()->whereKey($employee->getKey())->exists()) {
                $this->fail(__('site.leave_balances.employee_not_active'));
            }

            $leaveType = LeaveType::findOrFail($adjustment['leave_type_id']);
            if (! $leaveType->deduct_from_balance) {
                $this->fail(__('site.leave_balances.leave_type_not_deductible'));
            }

            $balance = LeaveBalance::query()
                ->where('employee_id', $employee->getKey())
                ->where('leave_type_id', $leaveType->getKey())
                ->first()
                ?? LeaveBalance::create([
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

            return LeaveTransaction::create([
                'employee_id' => $employee->getKey(),
                'leave_type_id' => $leaveType->getKey(),
                'transaction_type' => LeaveTransactionType::from($adjustment['transaction_type']),
                'days' => $days,
                'note' => $adjustment['note'] ?? null,
                'created_by' => $user->getKey(),
            ]);
        });
    }

    /**
     * Apply every leave policy whose accrual is due in the month starting at $periodStart.
     */
    public function accrueForPeriod(CarbonInterface $periodStart, array $excludedEmails = []): array
    {
        $period = $periodStart->format('Y-m');

        return $this->policiesToAccrueIn($periodStart)
            ->mapWithKeys(fn (LeavePolicy $policy): array => [
                $policy->leaveType->code => $this->accruePolicy(
                    $policy->leaveType,
                    (float) $policy->accrual_days,
                    $period,
                    $excludedEmails,
                ),
            ])
            ->all();
    }

    /**
     * The newest policy in effect on $periodStart governs each leave type; it accrues only when
     * accrual is enabled, its frequency is due this month and its leave type is active and balance-deducting.
     */
    private function policiesToAccrueIn(CarbonInterface $periodStart): Collection
    {
        return LeavePolicy::query()
            ->with('leaveType')
            ->whereDate('effective_from', '<=', $periodStart)
            ->where(fn ($query) => $query
                ->whereNull('effective_to')
                ->orWhereDate('effective_to', '>=', $periodStart))
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->get()
            ->unique('leave_type_id')
            ->filter(fn (LeavePolicy $policy): bool => $policy->is_accrual_enabled
                && (float) $policy->accrual_days > 0
                && $policy->accrual_frequency?->isDueIn($periodStart)
                && $policy->leaveType->is_active
                && $policy->leaveType->deduct_from_balance);
    }

    /**
     * Grant the one-time seniority leave on January 1st of $year to every eligible employee who has
     * worked at least $minYears full years by that date and has never received it.
     * Returns the number of employees credited.
     */
    public function grantSeniority(LeaveType $leaveType, float $days, int $minYears, int $year, array $excludedEmails = []): int
    {
        $yearStart = CarbonImmutable::create($year);
        $eligibleEmployees = $this->eligibleEmployees($excludedEmails)
                             ->whereDate('date_of_joining', '<=', $yearStart->subYears($minYears))
                             ->whereDoesntHave(
                                 'leaveTransactions',
                                 fn ($query) => $query->where('transaction_type', LeaveTransactionType::SENIORITY)
                             );

        return $this->processLeaveAccrual(
            $eligibleEmployees,
            $leaveType,
            LeaveTransactionType::SENIORITY,
            $days,
            (string) $year,
        );
    }

    /**
     * Credit one period's accrual to every eligible employee not yet credited for that period,
     * skipping employees at the yearly cap. Returns the number of employees credited.
     */
    private function accruePolicy(LeaveType $leaveType, float $days, string $period, array $excludedEmails): int
    {
        return $this->processLeaveAccrual(
            $this->eligibleEmployees($excludedEmails),
            $leaveType,
            LeaveTransactionType::ACCRUAL,
            $days,
            $period,
        );
    }

    /**
     * Active Permanent/Contract employees whose account email is not excluded.
     */
    private function eligibleEmployees(array $excludedEmails): Builder
    {
        return Employee::query()
            ->active()
            ->whereIn('contract_type', [ContractType::PERMANENT, ContractType::CONTRACT])
            ->whereHas('user', fn ($query) => $query->whereNotIn('email', $excludedEmails));
    }

    private function processLeaveAccrual(
        Builder $employees,
        LeaveType $leaveType,
        LeaveTransactionType $type,
        float $days,
        string $period
    ): int{
        $credited = 0;
        $employees
            ->whereDoesntHave('leaveTransactions', fn ($query) => $query
                ->where('leave_type_id', $leaveType->getKey())
                ->where('transaction_type', $type)
                ->where('period', $period))
            ->select('id')
            ->chunkById(200, function ($employees) use ($leaveType, $type, $days, $period, &$credited): void {
                foreach ($employees as $employee) {
                    if ($this->addLeaveToEmployee($employee->getKey(), $leaveType, $type, $days, $period)) {
                        $credited++;
                    }
                }
            });

        return $credited;
    }

    /**
     * Accruals within the period's calendar year are capped at the leave type's max_days_per_year (null = unlimited).
     */
    private function addLeaveToEmployee(
        int $employeeId,
        LeaveType $leaveType,
        LeaveTransactionType $type,
        float $days,
        string $period): bool
    {
        try {
            return DB::transaction(function () use ($employeeId, $leaveType, $type, $days, $period): bool {
                if ($type === LeaveTransactionType::ACCRUAL && $leaveType->max_days_per_year !== null) {
                    $accruedThisYear = (float) LeaveTransaction::query()
                        ->where('employee_id', $employeeId)
                        ->where('leave_type_id', $leaveType->getKey())
                        ->where('transaction_type', LeaveTransactionType::ACCRUAL)
                        ->where('period', 'like', substr($period, 0, 4).'-%')
                        ->sum('days');

                    $days = min($days, (float) $leaveType->max_days_per_year - $accruedThisYear);

                    if ($days <= 0) {
                        return false;
                    }
                }

                LeaveTransaction::create([
                    'employee_id' => $employeeId,
                    'leave_type_id' => $leaveType->getKey(),
                    'transaction_type' => $type,
                    'days' => $days,
                    'period' => $period,
                ]);

                LeaveBalance::query()
                    ->firstOrCreate(
                        ['employee_id' => $employeeId, 'leave_type_id' => $leaveType->getKey()],
                        ['remaining' => 0],
                    )
                    ->increment('remaining', $days);

                return true;
            });
        } catch (UniqueConstraintViolationException) {
            return false;
        }
    }
}

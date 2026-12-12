<?php

namespace App\Queries;

use App\Enums\LeaveApplicationStatus;
use App\Enums\LeaveTransactionType;
use App\Filters\EmployeeFilter;
use App\Models\Employee;
use App\Models\LeaveBalance;
use App\Models\LeaveType;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;

class LeaveBalanceQuery
{
    public function __construct(
        private readonly EmployeeFilter $employeeFilter,
    ) {}

    /**
     * Leave types available for balance management; only balance-deducting types keep a balance.
     */
    public function leaveTypeOptions(): EloquentCollection
    {
        return $this->deductibleLeaveTypes()->get(['id', 'name', 'is_active']);
    }

    /**
     * Years available for balance management, from next year for advance allocation
     * back to the earliest recorded balance, newest first.
     *
     * @return array<int, int>
     */
    public function yearOptions(): array
    {
        $currentYear = now()->year;
        $firstYear = min(
            $currentYear,
            LeaveBalance::query()->min('year') ?? $currentYear
        );
        $years = range($currentYear + 1, $firstYear);

        return array_combine($years, $years);
    }

    public function paginate(LeaveType $leaveType, int $year, array $filters): LengthAwarePaginator
    {
        $employees = Employee::query()
            ->active()
            ->visible()
            ->select([
                'employees.id',
                'employees.employee_id',
                'employees.first_name',
                'employees.last_name',
                'employees.email',
                'employees.avatar',
            ]);

        return $this->withBalanceSummary($employees, 'leave_type_id', $leaveType->getKey(), $year)
            ->when(
                $filters['search'] ?? null,
                fn (Builder $query, $value) => $this->employeeFilter->searchEmployee($query, $value)
            )
            ->orderBy('employees.id')
            ->paginate(20)
            ->withQueryString();
    }

    /**
     * Balance summary of the employee in the given year for every leave type that deducts from a balance.
     */
    public function summariesFor(Employee $employee, int $year): EloquentCollection
    {
        $leaveTypes = $this->deductibleLeaveTypes();

        return $this->withBalanceSummary($leaveTypes, 'employee_id', $employee->getKey(), $year)->get();
    }

    public function transactions(Employee $employee, int $year): LengthAwarePaginator
    {
        return $employee->leaveTransactions()
            ->where('year', $year)
            ->with([
                'leaveType:id,name',
                'application:id,start_date,end_date',
                'createdBy:id,name',
            ])
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();
    }

    private function deductibleLeaveTypes(): Builder
    {
        return LeaveType::query()
            ->where('deduct_from_balance', true)
            ->orderByDesc('is_active')
            ->orderBy('id');
    }

    private function withBalanceSummary(Builder $query, string $scopeColumn, int $scopeId, int $year): Builder
    {
        return $query
            ->withSum(
                ['leaveBalances as remaining_days' => fn (Builder $query) => $query
                    ->where($scopeColumn, $scopeId)
                    ->where('year', $year),
                ],
                'remaining'
            )
            ->withSum(
                ['leaveTransactions as granted_days' => fn (Builder $query) => $query
                    ->where($scopeColumn, $scopeId)
                    ->where('year', $year)
                    ->whereIn('transaction_type', LeaveTransactionType::values(LeaveTransactionType::grantedTypes())),
                ],
                'days'
            )
            ->withSum(
                ['leaveTransactions as used_days' => fn (Builder $query) => $query
                    ->where($scopeColumn, $scopeId)
                    ->where('year', $year)
                    ->whereIn('transaction_type', LeaveTransactionType::values(LeaveTransactionType::usedTypes())),
                ],
                'days'
            )
            ->withSum(
                ['leaveApplications as pending_days' => fn (Builder $query) => $query
                    ->where($scopeColumn, $scopeId)
                    ->whereYear('start_date', $year)
                    ->where('status', LeaveApplicationStatus::PENDING->value),
                ],
                'days'
            );
    }
}

<?php

namespace App\Queries;

use App\Enums\LeaveApplicationStatus;
use App\Enums\LeaveTransactionType;
use App\Filters\EmployeeFilter;
use App\Models\Employee;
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
     * Only leave types that deduct from a balance have one to show.
     */
    public function leaveTypeOptions(): EloquentCollection
    {
        return $this->deductibleLeaveTypes()->get(['id', 'name', 'is_active']);
    }

    public function paginate(LeaveType $leaveType, array $filters): LengthAwarePaginator
    {
        $employees = Employee::query()
            ->active()
            ->select([
                'employees.id',
                'employees.employee_id',
                'employees.first_name',
                'employees.last_name',
                'employees.email',
                'employees.avatar',
            ]);

        return $this->withBalanceSummary($employees, 'leave_type_id', $leaveType->getKey())
            ->when(
                $filters['search'] ?? null,
                fn (Builder $query, $value) => $this->employeeFilter->searchEmployeeOption($query, $value)
            )
            ->orderBy('employees.id')
            ->paginate(20)
            ->withQueryString();
    }

    /**
     * Balance summary of the employee for every leave type that deducts from a balance.
     */
    public function summariesFor(Employee $employee): EloquentCollection
    {
        $leaveTypes = $this->deductibleLeaveTypes()
            ->select(['leave_types.id', 'leave_types.name', 'leave_types.code', 'leave_types.is_active']);

        return $this->withBalanceSummary($leaveTypes, 'employee_id', $employee->getKey())->get();
    }

    public function transactions(Employee $employee): LengthAwarePaginator
    {
        return $employee->leaveTransactions()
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

    private function withBalanceSummary(Builder $query, string $scopeColumn, int $scopeId): Builder
    {
        return $query
            ->withSum(
                ['leaveBalances as remaining_days' => fn (Builder $query) => $query->where($scopeColumn, $scopeId)],
                'remaining'
            )
            ->withSum(
                ['leaveTransactions as granted_days' => fn (Builder $query) => $query
                    ->where($scopeColumn, $scopeId)
                    ->whereIn('transaction_type', LeaveTransactionType::values(LeaveTransactionType::grantedTypes())),
                ],
                'days'
            )
            ->withSum(
                ['leaveTransactions as used_days' => fn (Builder $query) => $query
                    ->where($scopeColumn, $scopeId)
                    ->whereIn('transaction_type', LeaveTransactionType::values(LeaveTransactionType::usedTypes())),
                ],
                'days'
            )
            ->withSum(
                ['leaveApplications as pending_days' => fn (Builder $query) => $query
                    ->where($scopeColumn, $scopeId)
                    ->where('status', LeaveApplicationStatus::PENDING->value),
                ],
                'days'
            );
    }
}

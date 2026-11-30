<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class LeaveApplicationFilter
{
    public function __construct(
        private readonly EmployeeFilter $employeeFilter,
    ) {}

    public function apply(
        Builder $query,
        array $filters = []
    ): Builder {
        return $query
            ->when(
                $filters['search'] ?? null,
                fn (Builder $query, $value) => $query->whereHas(
                    'employee',
                    fn (Builder $query) => $this->employeeFilter->searchEmployeeOption($query, $value)
                )
            )
            ->when(
                $filters['status'] ?? null,
                fn (Builder $query, $value) => $query->where('status', $value)
            )
            ->when(
                $filters['employee_id'] ?? null,
                fn (Builder $query, $value) => $query->where('employee_id', $value)
            )
            ->when(
                $filters['team_id'] ?? null,
                fn (Builder $query, $value) => $query->where('team_id', $value)
            )
            ->when(
                $filters['leave_type_id'] ?? null,
                fn (Builder $query, $value) => $query->where('leave_type_id', $value)
            )
            ->when(
                $this->parseDate($filters['start_date'] ?? null),
                fn (Builder $query, Carbon $date) => $query->whereDate('start_date', '>=', $date)
            )
            ->when(
                $this->parseDate($filters['end_date'] ?? null),
                fn (Builder $query, Carbon $date) => $query->whereDate('end_date', '<=', $date)
            );
    }

    private function parseDate(?string $value): ?Carbon
    {
        return $value && Carbon::hasFormat($value, 'd/m/Y')
            ? Carbon::createFromFormat('d/m/Y', $value)->startOfDay()
            : null;
    }
}

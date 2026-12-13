<?php

namespace App\Queries;

use App\Filters\LeaveApplicationFilter;
use App\Models\LeaveApplication;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class LeaveApplicationQuery
{
    public function __construct(
        private readonly LeaveApplicationFilter $leaveApplicationFilter,
    ) {}

    public function paginate(array $filters, User $user): LengthAwarePaginator
    {
        return $this->leaveApplicationFilter
            ->apply(LeaveApplication::query(), $filters)
            ->when(
                $filters['pending_my_approval'] ?? null,
                fn (Builder $query) => $query->awaitingApprovalBy($user)
            )
            ->when(
                $filters['mine'] ?? null,
                fn (Builder $query) => $query->submittedBy($user)
            )
            ->with([
                'employee:id,employee_id,first_name,last_name,avatar,email,reporting_manager_id',
                'employee.reportingManager' => fn ($query) => $query->active()->select(['id', 'first_name', 'last_name']),
                'team:id,name',
                'leaveType:id,name,is_paid',
                'approver:id,first_name,last_name',
                'canceller:id,first_name,last_name',
            ])
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();
    }

    public function statusCounts(): Collection
    {
        return LeaveApplication::query()
            ->toBase()
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');
    }

    public function awaitingApprovalCount(User $user): int
    {
        return LeaveApplication::query()->awaitingApprovalBy($user)->count();
    }

    public function submittedCount(User $user): int
    {
        return LeaveApplication::query()->submittedBy($user)->count();
    }
}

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
        $pendingMyApproval = $filters['pending_my_approval'] ?? null;
        $mine = $filters['mine'] ?? null;

        return $this->leaveApplicationFilter
            ->apply(LeaveApplication::query(), $filters)
            ->when(
                $pendingMyApproval,
                fn (Builder $query) => $query->awaitingApprovalBy($user)
            )
            ->when(
                $mine,
                fn (Builder $query) => $query->submittedBy($user)
            )
            ->when(
                ! $pendingMyApproval && ! $mine,
                fn (Builder $query) => $query->visibleTo($user)
            )
            ->with([
                'employee',
                'employee.reportingManager',
                'team',
                'leaveType',
                'approver',
                'canceller',
            ])
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();
    }

    public function statusCounts(User $user): Collection
    {
        return LeaveApplication::query()
            ->visibleTo($user)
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

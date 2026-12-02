<?php

namespace App\Queries;

use App\Filters\LeaveApplicationFilter;
use App\Models\LeaveApplication;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class LeaveApplicationQuery
{
    public function __construct(
        private readonly LeaveApplicationFilter $leaveApplicationFilter,
    ) {}

    public function paginate(array $filters): LengthAwarePaginator
    {
        return $this->leaveApplicationFilter
            ->apply(LeaveApplication::query(), $filters)
            ->with([
                'employee:id,employee_id,first_name,last_name,avatar,email',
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
}

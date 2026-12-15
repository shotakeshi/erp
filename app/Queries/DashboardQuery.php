<?php

namespace App\Queries;

use App\Enums\LeaveApplicationStatus;
use App\Enums\UserStatus;
use App\Models\Employee;
use App\Models\LeaveApplication;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;

class DashboardQuery
{
    public function employeeOverview(): array
    {
        $statusCounts = Employee::query()
            ->visible()
            ->leftJoin('users', 'users.id', '=', 'employees.user_id')
            ->toBase()
            ->selectRaw('users.status as status, count(*) as count')
            ->groupBy('users.status')
            ->pluck('count', 'status');

        return [
            'total' => (int) $statusCounts->sum(),
            'active' => (int) $statusCounts->get(UserStatus::ACTIVE->value, 0),
            'on_leave' => (int) $statusCounts->get(UserStatus::ON_LEAVE->value, 0),
            'terminated' => (int) $statusCounts->get(UserStatus::TERMINATED->value, 0),
        ];
    }

    public function leaveOn(CarbonInterface $date): array
    {
        $applications = LeaveApplication::query()
            ->where('status', LeaveApplicationStatus::APPROVED)
            ->whereDate('start_date', '<=', $date)
            ->whereDate('end_date', '>=', $date)
            ->whereIn('employee_id', Employee::query()->visible()->select('id'))
            ->with([
                'employee:id,first_name,last_name',
                'team:id,name',
            ])
            ->get(['id', 'employee_id', 'team_id', 'is_half_day', 'half_day_session']);

        $teams = $applications
            ->groupBy('team_id')
            ->map(fn (EloquentCollection $teamApplications): array => [
                'name' => $teamApplications->first()->team?->name,
                'employees' => $teamApplications
                    ->groupBy('employee_id')
                    ->map(fn (EloquentCollection $employeeApplications): array => [
                        'name' => $employeeApplications->first()->employee->full_name,
                        'session' => $this->leaveSession($employeeApplications),
                    ])
                    ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
                    ->values(),
            ])
            ->sortBy([
                fn (array $a, array $b): int => ($a['name'] === null) <=> ($b['name'] === null),
                fn (array $a, array $b): int => strnatcasecmp($a['name'] ?? '', $b['name'] ?? ''),
            ])
            ->values();

        return [
            'teams' => $teams,
            'employee_count' => $applications->unique('employee_id')->count(),
        ];
    }

    private function leaveSession(EloquentCollection $employeeApplications): string
    {
        $sessions = $employeeApplications->pluck('half_day_session')->unique();

        if ($employeeApplications->contains('is_half_day', false) || $sessions->count() > 1) {
            return 'full_day';
        }

        return $sessions->first();
    }
}

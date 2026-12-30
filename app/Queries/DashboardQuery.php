<?php

namespace App\Queries;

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

    /**
     * Approved leave of the working week (Monday to Friday) containing the date, keyed by day in Y-m-d format.
     */
    public function leaveInWeekOf(CarbonInterface $date): Collection
    {
        $monday = $date->copy()->startOfWeek(CarbonInterface::MONDAY);
        $days = collect(range(0, 4))->map(fn (int $offset): CarbonInterface => $monday->copy()->addDays($offset));

        $applications = LeaveApplication::query()
            ->approvedBetween($days->first(), $days->last())
            ->whereIn('employee_id', Employee::query()->visible()->select('id'))
            ->with([
                'employee:id,first_name,last_name',
                'team:id,name',
            ])
            ->get(['id', 'employee_id', 'team_id', 'start_date', 'end_date', 'is_half_day', 'half_day_session']);

        return $days->mapWithKeys(fn (CarbonInterface $day): array => [
            $day->toDateString() => [
                'date' => $day,
                ...$this->summarizeLeave($applications->filter(
                    fn (LeaveApplication $application): bool => $day->betweenIncluded($application->start_date, $application->end_date)
                )),
            ],
        ]);
    }

    /**
     * @return array{teams: Collection, employee_count: int}
     */
    private function summarizeLeave(EloquentCollection $applications): array
    {
        $teams = $applications
            ->groupBy('team_id')
            ->map(fn (EloquentCollection $teamApplications): array => [
                'name' => $teamApplications->first()->team?->name,
                'employees' => $teamApplications
                    ->groupBy('employee_id')
                    ->map(fn (EloquentCollection $employeeApplications): array => [
                        'name' => $employeeApplications->first()->employee->full_name,
                        'session' => LeaveApplication::sessionOf($employeeApplications),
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
}

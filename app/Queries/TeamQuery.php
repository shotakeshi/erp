<?php

namespace App\Queries;

use App\Filters\EmployeeFilter;
use App\Filters\TeamFilter;
use App\Models\Employee;
use App\Models\Team;
use App\Models\TeamAssignment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Collection;

class TeamQuery
{
    public const HISTORY_PAGE_NAME = 'history_page';

    public function __construct(
        private readonly TeamFilter $teamFilter,
        private readonly EmployeeFilter $employeeFilter,
    ) {}

    public function paginate(array $filters): LengthAwarePaginator
    {
        return $this->paginateTeams(Team::query(), $filters, withPreviews: true);
    }

    public function paginateTrashed(array $filters): LengthAwarePaginator
    {
        return $this->paginateTeams(Team::onlyTrashed(), $filters);
    }

    public function forSelectRoles(): Collection
    {
        return TeamAssignment::query()
            ->distinct()
            ->orderBy('role')
            ->pluck('role');
    }

    public function forSelect(): EloquentCollection
    {
        return Team::query()
            ->select(['id', 'name'])
            ->orderBy('name')
            ->get();
    }

    /**
     * Ids of the teams each employee currently belongs to, keyed by employee id.
     *
     * @return array<int, array<int, int>>
     */
    public function teamOptionsByEmployee(): array
    {
        return TeamAssignment::query()
            ->currentAssignment()
            ->get(['employee_id', 'team_id'])
            ->groupBy('employee_id')
            ->map(fn (Collection $assignments): array => $assignments->pluck('team_id')->all())
            ->all();
    }

    private function paginateTeams(
        Builder $query,
        array $filters,
        bool $withPreviews = false,
    ): LengthAwarePaginator {
        $query = $this->teamFilter
            ->apply($query, $filters)
            ->select([
                'id',
                'name',
                'code',
                'logo',
                'description',
            ]);

        if ($withPreviews) {
            $this->withCurrentAssignmentCounts($query);
            $this->withCardPeoplePreviews($query);
        }

        return $query
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();
    }

    /**
     * Load a small preview of people for each card on the Team index.
     */
    private function withCardPeoplePreviews(Builder $query): void
    {
        $employee = new Employee;
        $columns = [
            $employee->qualifyColumn('id'),
            $employee->qualifyColumn('first_name'),
            $employee->qualifyColumn('last_name'),
            $employee->qualifyColumn('avatar'),
        ];

        $preview = static function (BelongsToMany $relation) use ($columns): void {
            $relation->select($columns)
                ->orderByPivot('start_date')
                ->limit(3);
        };

        $query->with([
            'members' => $preview,
        ]);
    }

    private function withCurrentAssignmentCounts(Builder $query): void
    {
        $query->withCount([
            'assignments as current_members_count' => static fn (Builder $query) => $query->currentAssignment(),
        ]);
    }

    /**
     * Get the list of members currently assigned to the team.
     */
    public function currentAssignments(Team $team, $search = ''): LengthAwarePaginator
    {
        return $team->assignments()
            ->currentAssignment()
            ->when(filled($search), fn (Builder $query) => $query->whereHas(
                'employee', fn (Builder $employee) => $this->employeeFilter->searchEmployee($employee, $search),
            ))
            ->select([
                'id',
                'team_id',
                'employee_id',
                'role',
                'start_date',
            ])
            ->with($this->assignmentEmployeeRelations())
            ->orderBy('start_date')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();
    }

    /**
     * Team member history.
     */
    public function assignmentHistories(Team $team): LengthAwarePaginator
    {
        return $team->assignments()
            ->select([
                'id',
                'team_id',
                'employee_id',
                'role',
                'start_date',
                'end_date',
                'is_current',
                'end_reason',
                'end_reason_note',
                'created_by',
                'ended_by',
            ])
            ->with(
                'employee:id,user_id,first_name,last_name,avatar,email,deleted_at',
                'employee.user:id,email',
                'createdBy:id,name',
                'endedBy:id,name',
            )
            ->orderByDesc('is_current')
            ->orderBy('id')
            ->paginate(20, pageName: self::HISTORY_PAGE_NAME)
            ->withQueryString();
    }

    /**
     * Declare employee relations to eager load for assignments.
     */
    private function assignmentEmployeeRelations(): array
    {
        $columns = [
            'id',
            'user_id',
            'avatar',
            'email',
            'phone',
            'employee_id',
            'deleted_at',
            'first_name',
            'last_name',
            'department_id',
            'position_id',
        ];

        return [
            'employee' => fn (Relation $query) => $query
                ->select($columns)->with([
                    'user:id,email',
                    'department:id,name',
                    'position:id,name',
                ]),
        ];
    }
}

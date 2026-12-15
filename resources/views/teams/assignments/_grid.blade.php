<div class="row">
    @forelse ($assignments as $assignment)
        @php
            $employee = $assignment->employee;
            $employeeIsDeleted = $employee->trashed();
            $canViewEmployee = !$employeeIsDeleted && auth()->user()->can('view', $employee);
        @endphp

        <div class="col-sm-6 col-lg-3">
            <div class="card team-card" style="height: 270px">
                <div class="card-body text-center">
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">{{ $employee->employee_id }}</span>
                        <div class="dropdown d-inline-block">
                            <a
                                type="button"
                                class="nav-link dropdown-toggle arrow-none"
                                id="team-actions-{{ $assignment->id }}"
                                data-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false"
                            >
                                <i class="fas fa-ellipsis-v font-16 text-muted"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right"
                                 aria-labelledby="team-actions-{{ $assignment->id }}">
                                @if ($canViewEmployee)
                                    <a class="dropdown-item text-gray"
                                       href="{{ route('employees.show', $employee) }}">
                                        {{ __('common.button.view') }}
                                    </a>
                                @endif
                                @can('teams.members.manage')
                                    <a
                                        type="button"
                                        class="dropdown-item text-danger"
                                        data-toggle="modal"
                                        data-target="#remove-assignment-modal"
                                        data-assignment-action="{{ route('teams.assignments.destroy', [$team, $employee]) }}"
                                        data-employee-id="{{ $employee->id }}"
                                        data-start-date="{{ $assignment->start_date->toDateString() }}"
                                        data-assignment-description="{{ __('site.teams.remove_member_confirmation', ['employee' => $employee->full_name]) }}"
                                        title="{{ __('site.teams.remove_member_title') }}"
                                        aria-label="{{ __('site.teams.remove') }}"
                                    >
                                        {{ __('site.teams.remove') }}
                                    </a>
                                @endcan
                            </div>
                        </div>
                    </div>

                    <img
                        src="{{ image_url($employee->avatar) }}"
                        alt="{{ $employee->full_name }}"
                        class="rounded-circle thumb-xl d-block mx-auto mb-2"
                    >

                    <h5 class="client-name mb-2">
                        @if ($canViewEmployee)
                            <a href="{{ route('employees.show', $employee) }}" class="text-primary">
                                {{ $employee->full_name }}
                            </a>
                        @else
                            <span>{{ $employee->full_name }}</span>
                        @endif
                    </h5>

                    <p class="font-12 text-muted mb-2">
                        @if ($employeeIsDeleted || auth()->user()->cannot('teams.members.manage'))
                            {{ $assignment->role }}
                        @else
                            <x-form.editable
                                name="role"
                                :pk="$assignment->id"
                                :url="route('teams.assignments.update', [$team, $employee])"
                                :title="__('site.teams.role')"
                                :maxlength="50"
                            >{{ $assignment->role }}</x-form.editable>
                        @endif
                    </p>

                    <div class="font-12 text-muted text-nowrap mb-2">
                        <div class="mr-2">
                            <i class="fas fa-envelope text-info mr-1" aria-hidden="true"></i>
                            {{ $employee->email }}
                        </div>
                        @can('viewSensitive', $employee)
                            <div>
                                <i class="fas fa-phone text-info mr-1" aria-hidden="true"></i>
                                {{ format_phone($employee->phone) ?: '-' }}
                            </div>
                        @endcan
                    </div>

                    @if ($employeeIsDeleted)
                        <span class="text-danger font-12"
                              title="{{ __('site.teams.deleted_employee_action_unavailable') }}">
                            <i class="ti ti-close mr-1" aria-hidden="true"></i>
                            {{ __('site.teams.employee_deleted') }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="text-center text-muted py-4">
                <i class="fas fa-user-friends d-block font-20 mb-2" aria-hidden="true"></i>
                {{ __('site.teams.no_current_members') }}
            </div>
        </div>
    @endforelse
</div>

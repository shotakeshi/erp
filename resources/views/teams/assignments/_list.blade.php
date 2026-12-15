<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered mb-0 table-centered">
                <thead>
                    <tr>
                        <th>{{ __('site.teams.employee_code') }}</th>
                        <th>{{ __('site.teams.employee') }}</th>
                        <th>{{ __('site.teams.department') }}</th>
                        <th>{{ __('site.teams.role') }}</th>
                        <th>{{ __('site.teams.start_date') }}</th>
                        <th class="text-center">{{ __('site.teams.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($assignments as $assignment)
                        @php
                            $employee = $assignment->employee;
                            $employeeIsDeleted = $employee->trashed();
                            $canViewEmployee = !$employeeIsDeleted && auth()->user()->can('view', $employee);
                        @endphp
                        <tr>
                            <td>#{{ $employee->employee_id }}</td>
                            <td>
                                <div class="media align-items-center">
                                    @if ($canViewEmployee)
                                        <a href="{{ route('employees.show', $employee) }}">
                                            <img
                                                src="{{ image_url($employee->avatar) }}"
                                                alt="{{ $employee->full_name }}"
                                                class="rounded-circle thumb-md"
                                            >
                                        </a>
                                    @else
                                        <img
                                            src="{{ image_url($employee->avatar) }}"
                                            alt="{{ $employee->full_name }}"
                                            class="rounded-circle thumb-md"
                                        >
                                    @endif
                                    <div class="media-body align-self-center ml-3">
                                        @if ($canViewEmployee)
                                            <a
                                                href="{{ route('employees.show', $employee) }}"
                                                class="font-weight-bold text-primary"
                                            >
                                                {{ $employee->full_name }}
                                            </a>
                                        @else
                                            <span class="font-weight-bold">{{ $employee->full_name }}</span>
                                        @endif
                                        @if ($employeeIsDeleted)
                                            <span class="badge badge-soft-danger ml-1">
                                                <i class="ti ti-close mr-1" aria-hidden="true"></i>{{ __('site.teams.employee_deleted') }}
                                            </span>
                                        @endif
                                        <p class="mb-0 font-12 text-muted">{{ $employee->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $employee->department?->name ?? '--' }} - {{ $employee->position?->name ?? '--' }}</td>
                            <td>
                                @if ($employeeIsDeleted || auth()->user()->cannot('teams.members.manage'))
                                    {{ $assignment->role ?: '-' }}
                                @else
                                    <x-form.editable
                                        name="role"
                                        :pk="$assignment->id"
                                        :url="route('teams.assignments.update', [$team, $employee])"
                                        :title="__('site.teams.role')"
                                        :maxlength="50"
                                    >{{ $assignment->role }}</x-form.editable>
                                @endif
                            </td>
                            <td class="text-nowrap">{{ $assignment->start_date->format('d/m/Y') }}</td>
                            <td class="text-center">
                                @can('teams.members.manage')
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-toggle="modal"
                                        data-target="#remove-assignment-modal"
                                        data-assignment-action="{{ route('teams.assignments.destroy', [$team, $employee]) }}"
                                        data-employee-id="{{ $employee->id }}"
                                        data-start-date="{{ $assignment->start_date->toDateString() }}"
                                        data-assignment-description="{{ __('site.teams.remove_member_confirmation', ['employee' => $employee->full_name]) }}"
                                        title="{{ __('site.teams.remove_member_title') }}"
                                    >
                                        <i class="fas fa-user-minus" aria-hidden="true"></i>
                                    </button>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="fas fa-user-friends d-block font-20 mb-2" aria-hidden="true"></i>
                                {{ __('site.teams.no_current_members') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

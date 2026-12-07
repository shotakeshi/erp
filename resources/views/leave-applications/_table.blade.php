<div class="table-responsive">
    <table class="table table-bordered mb-0 table-centered">
        <thead class="bg-light">
            <tr>
                <th>{{ __('site.leave_applications.employee') }}</th>
                <th>{{ __('site.leave_applications.leave_type') }}</th>
                <th class="text-nowrap">{{ __('site.leave_applications.period') }}</th>
                <th class="text-nowrap">{{ __('site.leave_applications.status') }}</th>
                <th class="text-nowrap">{{ __('site.leave_applications.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($leaveApplications as $leaveApplication)
                @php
                    $startDate = $leaveApplication->start_date;
                    $endDate = $leaveApplication->end_date;
                    $isPending = $leaveApplication->status === \App\Enums\LeaveApplicationStatus::PENDING;
                    $isApproved = $leaveApplication->status === \App\Enums\LeaveApplicationStatus::APPROVED;
                    $canApprove = $isPending && auth()->user()->can('approve', $leaveApplication);
                    $canCancel = ($isPending || $isApproved) && auth()->user()->can('cancel', $leaveApplication);
                    $reportingManager = $leaveApplication->employee->reportingManager;
                    $processedBy = $leaveApplication->status === \App\Enums\LeaveApplicationStatus::CANCELLED
                        ? $leaveApplication->canceller
                        : $leaveApplication->approver;
                @endphp
                <tr>
                    <td class="text-nowrap">
                        <div class="media">
                            <img
                                src="{{ image_url($leaveApplication->employee->avatar) }}"
                                class="rounded-circle thumb-md"
                                alt="{{ $leaveApplication->employee->full_name }}"
                            >
                            <div class="media-body align-self-center ml-3">
                                <p class="font-14 font-weight-bold mb-0">{{ $leaveApplication->employee->full_name }}</p>
                                <p class="mb-0 font-12 text-muted">
                                    {{ $leaveApplication->employee->email }}
                                    @if($leaveApplication->team)
                                        <br>
                                        Team: {{ $leaveApplication->team->name }}
                                    @endif
                                </p>
                            </div>
                        </div>
                    </td>
                    <td>
                        <p class="mb-1">
                            {{ $leaveApplication->leaveType->name }}
                            <span @class([
                                'badge ml-1',
                                'badge-soft-success' => $leaveApplication->leaveType->is_paid,
                                'badge-soft-warning' => ! $leaveApplication->leaveType->is_paid,
                            ])>
                                {{ $leaveApplication->leaveType->is_paid ? __('site.leave_types.paid') : __('site.leave_types.unpaid') }}
                            </span>
                        </p>
                        @include('leave-applications._expandable-text', [
                            'text' => $leaveApplication->reason,
                            'key' => 'reason-'.$leaveApplication->id,
                        ])
                    </td>
                    <td class="text-nowrap">
                        <p class="mb-1 font-weight-semibold">
                            <i class="far fa-calendar text-muted mr-1" aria-hidden="true"></i>
                            @if($startDate->equalTo($endDate))
                                {{ $startDate->format('d/m/Y') }}
                            @else
                                {{ $startDate->format('d/m/Y') }}
                                – {{ $endDate->format('d/m/Y') }}
                            @endif
                            ( {{ trans_choice('site.leave_applications.days_count', (float) $leaveApplication->days, ['count' => (float) $leaveApplication->days]) }} )
                            @if($leaveApplication->is_half_day && $leaveApplication->half_day_session)
                                · {{ __('site.leave_applications.'.$leaveApplication->half_day_session) }}
                            @endif
                        </p>
                        @if($isPending)
                            @php($daysUntilStart = $leaveApplication->days_until_start)
                            <span @class([
                                'badge',
                                'badge-soft-danger' => $daysUntilStart < 0,
                                'badge-soft-warning' => $daysUntilStart >= 0 && $daysUntilStart <= 3,
                                'badge-soft-info' => $daysUntilStart > 3,
                            ])>
                                @if($daysUntilStart < 0)
                                    {{ __('site.leave_applications.start_overdue') }}
                                @elseif($daysUntilStart === 0)
                                    {{ __('site.leave_applications.starts_today') }}
                                @else
                                    {{ trans_choice('site.leave_applications.starts_in', $daysUntilStart, ['count' => $daysUntilStart]) }}
                                @endif
                            </span>
                        @endif
                    </td>
                    <td>
                        <span class="{{ $leaveApplication->status->badgeClass() }}">
                            {{ $leaveApplication->status->label() }}
                        </span>
                        <p class="mb-0 mt-1 font-12 text-muted text-nowrap">
                            @if($isPending)
{{--                                @if($leaveApplication->waiting_days === 0)--}}
{{--                                    {{ __('site.leave_applications.submitted_today') }}--}}
{{--                                @else--}}
{{--                                    {{ trans_choice('site.leave_applications.waiting_days', $leaveApplication->waiting_days, ['count' => $leaveApplication->waiting_days]) }}--}}
{{--                                @endif--}}
{{--                                <br>--}}
                                {{ $reportingManager
                                    ? __('site.leave_applications.approver', ['name' => $reportingManager->full_name])
                                    : __('site.leave_applications.no_approver') }}
                            @elseif($processedBy)
                                {{ __('site.leave_applications.processed_by', ['name' => $processedBy->full_name]) }}
                            @endif
                        </p>
                        @if($leaveApplication->rejection_reason)
                            @include('leave-applications._expandable-text', [
                                'text' => $leaveApplication->rejection_reason,
                                'key' => 'rejection-reason-'.$leaveApplication->id,
                            ])
                        @endif
                    </td>
                    <td class="text-nowrap">
                        <a
                            href="{{ route('leave-applications.show', $leaveApplication) }}"
                            class="btn btn-sm btn-outline-gray"
                            aria-label="{{ __('common.button.view') }}"
                            title="{{ __('common.button.view') }}"
                        >
                            <i class="fas fa-eye" aria-hidden="true"></i>
                        </a>
                        @if($canApprove || $canCancel)
                            <div class="btn-group">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                    data-toggle="dropdown"
                                    aria-haspopup="true"
                                    aria-expanded="false"
                                >
                                    {{ __('site.leave_applications.update_status') }} <i class="mdi mdi-chevron-down" aria-hidden="true"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    @if($canApprove)
                                        <x-form.confirm-button
                                            :action="route('leave-applications.approve', $leaveApplication)"
                                            method="PATCH"
                                            :title="__('site.leave_applications.confirm_approve_title')"
                                            :text="__('site.leave_applications.confirm_approve_text', ['name' => $leaveApplication->employee->full_name])"
                                            :confirm-text="__('site.leave_applications.approve')"
                                            :cancel-text="__('common.button.cancel')"
                                            :label="__('site.leave_applications.approve')"
                                            icon="fas fa-check text-success"
                                            class="dropdown-item"
                                        />
                                        <button
                                            type="button"
                                            class="dropdown-item"
                                            data-toggle="modal"
                                            data-target="#reject-leave-modal"
                                            data-action="{{ route('leave-applications.reject', $leaveApplication) }}"
                                            data-leave-application-id="{{ $leaveApplication->id }}"
                                            data-employee="{{ $leaveApplication->employee->full_name }}"
                                        >
                                            <i class="fas fa-times text-danger" aria-hidden="true"></i>
                                            {{ __('site.leave_applications.reject') }}
                                        </button>
                                    @endif
                                    @if($canCancel)
                                        <x-form.confirm-button
                                            :action="route('leave-applications.cancel', $leaveApplication)"
                                            method="PATCH"
                                            :title="__('site.leave_applications.confirm_cancel_title')"
                                            :text="__('site.leave_applications.confirm_cancel_text', ['name' => $leaveApplication->employee->full_name])"
                                            :confirm-text="__('site.leave_applications.cancel_application')"
                                            :cancel-text="__('common.button.cancel')"
                                            :label="__('site.leave_applications.cancel_application')"
                                            icon="fas fa-ban text-muted"
                                            class="dropdown-item"
                                        />
                                    @endif
                                </div>
                            </div>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">{{ __('site.leave_applications.empty') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

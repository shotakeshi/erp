@push('title', __('site.leave_applications.detail'))
@extends('layouts.master')

@php
    $employee = $leaveApplication->employee;
    $startDate = $leaveApplication->start_date;
    $endDate = $leaveApplication->end_date;
    $days = (float) $leaveApplication->days;
    $isPending = $leaveApplication->status === \App\Enums\LeaveApplicationStatus::PENDING;
    $isApproved = $leaveApplication->status === \App\Enums\LeaveApplicationStatus::APPROVED;
    $canApprove = $isPending && auth()->user()->can('approve', $leaveApplication);
    $canReject = $isPending && auth()->user()->can('reject', $leaveApplication);
    $canCancel = ($isPending || $isApproved) && auth()->user()->can('cancel', $leaveApplication);
@endphp

@section('content')
    <x-page-title
        :title="__('site.leave_applications.detail')"
        :breadcrumbs="[
            ['title' => __('site.leave_applications.title'), 'url' => route('leave-applications.index')],
            ['title' => '#'.$leaveApplication->id],
        ]"
    />

    <div class="card">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <p class="font-14 font-weight-semibold mb-2">{{ __('site.leave_applications.submitter') }}</p>
                    <div class="media">
                        <img
                            src="{{ image_url($employee->avatar) }}"
                            class="rounded-circle thumb-xl"
                            alt="{{ $employee->full_name }}"
                        >
                        <div class="media-body align-self-center ml-3">
                            <h4 class="mt-0 mb-1 font-16 font-weight-semibold text-primary">{{ $employee->full_name }}</h4>
                            <p class="mb-1">
                                <i class="fas fa-id-badge fa-fw text-muted mr-1" aria-hidden="true"></i>
                                {{ $employee->employee_id }}
                            </p>
                            <p class="mb-0 text-break">
                                <i class="fas fa-envelope fa-fw text-muted mr-1" aria-hidden="true"></i>
                                <a href="mailto:{{ $employee->email }}">{{ $employee->email }}</a>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-5 d-md-flex justify-content-md-end mt-3 mt-md-0">
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex mb-2">
                            <i class="fas fa-building fa-fw text-muted mt-1 mr-2" aria-hidden="true"></i>
                            <span>
                                <span class="text-muted">{{ __('site.employees.department') }}:</span>
                                {{ $employee->department?->name ?? '-' }}
                            </span>
                        </li>
                        <li @class(['d-flex', 'mb-2' => $employee->teams->isNotEmpty()])>
                            <i class="fas fa-briefcase fa-fw text-muted mt-1 mr-2" aria-hidden="true"></i>
                            <span>
                                <span class="text-muted">{{ __('site.employees.position') }}:</span>
                                {{ $employee->position?->name ?? '-' }}
                            </span>
                        </li>
                        @if($employee->teams->isNotEmpty())
                            <li class="d-flex">
                                <i class="fas fa-users fa-fw text-muted mt-1 mr-2" aria-hidden="true"></i>
                                <span>
                                    <span class="text-muted">{{ __('site.leave_applications.team') }}:</span>
                                    {{ $employee->teams->pluck('name')->join(', ') }}
                                </span>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-7">
                            <div class="media">
                                <span class="avatar-box thumb-lg">
                                    <span class="avatar-title rounded-circle bg-soft-primary font-18">
                                        <i class="far fa-calendar-alt" aria-hidden="true"></i>
                                    </span>
                                </span>
                                <div class="media-body align-self-center ml-3">
                                    <h4 class="mt-0 mb-2 font-16 font-weight-semibold text-dark">
                                        {{ $leaveApplication->leaveType->name }}
                                    </h4>
                                    <div class="mb-2">
                                        <span class="{{ $leaveApplication->status->badgeClass() }}">
                                            {{ $leaveApplication->status->label() }}
                                        </span>
                                        <span @class([
                                            'badge ml-1',
                                            'badge-soft-success' => $leaveApplication->leaveType->is_paid,
                                            'badge-soft-warning' => ! $leaveApplication->leaveType->is_paid,
                                        ])>
                                            {{ $leaveApplication->leaveType->is_paid ? __('site.leave_types.paid') : __('site.leave_types.unpaid') }}
                                        </span>
                                    </div>
                                    <p class="mb-0">
                                        #{{ $leaveApplication->id }}
                                        · {{ __('site.leave_applications.submitted_at', ['time' => $leaveApplication->created_at->format('d/m/Y H:i')]) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5 d-md-flex justify-content-md-end mt-3 mt-md-0">
                            <ul class="list-unstyled mb-0">
                                <li class="d-flex mb-2">
                                    <i class="far fa-calendar-alt fa-fw text-muted mt-1 mr-2" aria-hidden="true"></i>
                                    <span>
                                        <span class="text-muted">{{ __('site.leave_applications.start_date') }}:</span>
                                        {{ $startDate->format('d/m/Y') }}
                                    </span>
                                </li>
                                <li class="d-flex mb-2">
                                    <i class="far fa-calendar-check fa-fw text-muted mt-1 mr-2" aria-hidden="true"></i>
                                    <span>
                                        <span class="text-muted">{{ __('site.leave_applications.end_date') }}:</span>
                                        {{ $endDate->format('d/m/Y') }}
                                    </span>
                                </li>
                                <li class="d-flex mb-2">
                                    <i class="far fa-clock fa-fw text-muted mt-1 mr-2" aria-hidden="true"></i>
                                    <span>
                                        {{ trans_choice('site.leave_applications.days_count', $days, ['count' => $days]) }}
                                        @if($leaveApplication->is_half_day && $leaveApplication->half_day_session)
                                            · {{ __('site.leave_applications.'.$leaveApplication->half_day_session) }}
                                        @endif
                                    </span>
                                </li>
                                <li @class(['d-flex', 'mb-2' => $isPending])>
                                    <i class="fas fa-users fa-fw text-muted mt-1 mr-2" aria-hidden="true"></i>
                                    <span>
                                        <span class="text-muted">{{ __('site.leave_applications.team') }}:</span>
                                        {{ $leaveApplication->team?->name ?? '-' }}
                                    </span>
                                </li>
                                @if($isPending)
                                    <li class="d-flex">
                                        <i class="fas fa-user-check fa-fw text-muted mt-1 mr-2" aria-hidden="true"></i>
                                        <span>
                                            {{ $employee->reportingManager
                                                ? __('site.leave_applications.approver', ['name' => $employee->reportingManager->full_name])
                                                : __('site.leave_applications.no_approver') }}
                                        </span>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>

                    <div class="border-top pt-3 mt-3">
                        <p class="font-14 font-weight-semibold mb-2">{{ __('site.leave_applications.reason') }}</p>
                        <p class="mb-0 text-break">{!! nl2br(e($leaveApplication->reason)) !!}</p>
                    </div>

                    @if($leaveApplication->approver || $leaveApplication->canceller)
                        <div class="row border-top pt-3 mt-3">
                            @if($leaveApplication->approver)
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <p class="font-14 font-weight-semibold mb-2">{{ __('site.leave_applications.processed_by_label') }}</p>
                                    <p class="mb-0">{{ $leaveApplication->approver->full_name }}</p>
                                    <p class="text-muted font-12 mb-0">{{ $leaveApplication->approved_at?->format('d/m/Y H:i') ?? '-' }}</p>
                                </div>
                            @endif
                            @if($leaveApplication->canceller)
                                <div class="col-md-6">
                                    <p class="font-14 font-weight-semibold mb-2">{{ __('site.leave_applications.cancelled_by_label') }}</p>
                                    <p class="mb-0">{{ $leaveApplication->canceller->full_name }}</p>
                                    <p class="text-muted font-12 mb-0">{{ $leaveApplication->cancelled_at?->format('d/m/Y H:i') ?? '-' }}</p>
                                </div>
                            @endif
                        </div>
                    @endif

                    @if($leaveApplication->rejection_reason)
                        <div class="border-top pt-3 mt-3">
                            <p class="font-14 font-weight-semibold mb-2">{{ __('site.leave_applications.rejection_reason') }}</p>
                            <p class="mb-0 text-break">{!! nl2br(e($leaveApplication->rejection_reason)) !!}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">{{ __('site.leave_applications.actions') }}</div>
                <div class="card-body">
                    @if($canApprove)
                        <x-form.confirm-button
                            :action="route('leave-applications.approve', $leaveApplication)"
                            method="PATCH"
                            :title="__('site.leave_applications.confirm_approve_title')"
                            :text="__('site.leave_applications.confirm_approve_text', ['name' => $employee->full_name])"
                            :confirm-text="__('site.leave_applications.approve')"
                            :cancel-text="__('common.button.cancel')"
                            :label="__('site.leave_applications.approve')"
                            icon="fas fa-check"
                            class="btn btn-outline-success btn-block mb-2"
                        />
                    @endif
                    @if($canReject)
                        <button
                            type="button"
                            class="btn btn-outline-danger btn-block mb-2"
                            data-toggle="modal"
                            data-target="#reject-leave-modal"
                            data-action="{{ route('leave-applications.reject', $leaveApplication) }}"
                            data-leave-application-id="{{ $leaveApplication->id }}"
                            data-employee="{{ $employee->full_name }}"
                        >
                            <i class="fas fa-times" aria-hidden="true"></i>
                            {{ __('site.leave_applications.reject') }}
                        </button>
                    @endif
                    @if($canCancel)
                        <x-form.confirm-button
                            :action="route('leave-applications.cancel', $leaveApplication)"
                            method="PATCH"
                            :title="__('site.leave_applications.confirm_cancel_title')"
                            :text="__('site.leave_applications.confirm_cancel_text', ['name' => $employee->full_name])"
                            :confirm-text="__('site.leave_applications.cancel_application')"
                            :cancel-text="__('common.button.cancel')"
                            :label="__('site.leave_applications.cancel_application')"
                            icon="fas fa-ban"
                            class="btn btn-outline-gray btn-block"
                        />
                    @endif
                    @if(! $canApprove && ! $canReject && ! $canCancel)
                        <p class="text-muted mb-0">
                            {{ $isPending || $isApproved
                                ? __('site.leave_applications.not_authorized')
                                : __('site.leave_applications.no_actions') }}
                        </p>
                    @endif
                </div>
            </div>

            @if($balanceSummary)
                <div class="card">
                    <div class="card-header">{{ __('site.leave_balances.title') }} {{ $startDate->year }}</div>
                    <div class="card-body">
                        @include('leave-balances._summary', [
                            'summary' => $balanceSummary,
                            'leaveType' => $balanceSummary,
                        ])
                    </div>
                </div>
            @endif
        </div>
    </div>

    @include('leave-applications._reject-modal')
@endsection

@push('css')
    <link href="{{ asset('plugins/sweet-alert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css">
@endpush

@push('scripts')
    <script src="{{ asset('plugins/sweet-alert2/sweetalert2.min.js') }}"></script>
@endpush

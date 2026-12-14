@push('title', $employee->full_name)
@extends('layouts.master')

@php
    $status = $employee->user?->status;
    $currentRole = $employee->user?->roles->first()?->name;
@endphp

@section('content')
    <x-page-title
        title="{{ __('site.employees.profile') }}"
        :breadcrumbs="[
            ['title' => __('site.employees.title'), 'url' => route('employees.index')],
            ['title' => $employee->full_name],
        ]"
    />

    <div class="card">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-7">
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
                        <li class="d-flex mb-2">
                            <i class="fas fa-briefcase fa-fw text-muted mt-1 mr-2" aria-hidden="true"></i>
                            <span>
                                <span class="text-muted">{{ __('site.employees.position') }}:</span>
                                {{ $employee->position?->name ?? '-' }}
                            </span>
                        </li>
                        <li class="d-flex mb-2">
                            <i class="fas fa-user-shield fa-fw text-muted mt-1 mr-2" aria-hidden="true"></i>
                            <span>
                                <span class="text-muted">{{ __('site.roles.role') }}:</span>
                                {{ $currentRole ?? __('site.roles.no_role') }}
                            </span>
                        </li>
                        <li class="d-flex">
                            <i class="fas fa-user-check fa-fw text-muted mt-1 mr-2" aria-hidden="true"></i>
                            <span>
                                <span class="text-muted">{{ __('site.employees.employee_status') }}:</span>
                                @if ($status)
                                    <span class="{{ $status->badgeClass() }}">{{ $status->label() }}</span>
                                @else
                                    -
                                @endif
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <ul id="employee-profile-tabs" class="nav nav-pills mb-0" role="tablist">
                        <li class="nav-item">
                            <a
                                id="employee-overview-tab"
                                class="nav-link active"
                                data-toggle="pill"
                                href="#employee-overview"
                                role="tab"
                                aria-controls="employee-overview"
                                aria-selected="true"
                            >
                                {{ __('site.employees.overview') }}
                            </a>
                        </li>
                        @can('activity_logs.view')
                            <li class="nav-item">
                                <a
                                    id="employee-activity-tab"
                                    class="nav-link"
                                    data-toggle="pill"
                                    href="#employee-activity"
                                    role="tab"
                                    aria-controls="employee-activity"
                                    aria-selected="false"
                                >
                                    {{ __('site.employees.activity') }}
                                </a>
                            </li>
                        @endcan
                    </ul>

                    <div class="tab-content" id="employee-profile-tab-content">
                        <div
                            id="employee-overview"
                            class="tab-pane fade show active"
                            role="tabpanel"
                            aria-labelledby="employee-overview-tab"
                        >
                            @include('employees._profile-overview', [
                                'employee' => $employee,
                                'province' => $province,
                                'ward' => $ward,
                            ])
                        </div>

                        @can('activity_logs.view')
                            <div
                                id="employee-activity"
                                class="tab-pane fade"
                                role="tabpanel"
                                aria-labelledby="employee-activity-tab"
                            >
                                @include('employees._activities', ['activities' => $activities])
                            </div>
                        @endcan
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">{{ __('site.employees.actions') }}</div>
                <div class="card-body">
                    @can('employees.edit')
                        <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-outline-warning btn-block mb-2">
                            <i class="fas fa-edit" aria-hidden="true"></i>
                            {{ __('site.employees.edit') }}
                        </a>
                    @endcan
                    @if (! $employee->user?->is(auth()->user()))
                        @can('roles.edit')
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-primary btn-block mb-2"
                                data-toggle="modal"
                                data-target="#employee-role-modal"
                            >
                                <i class="fas fa-user-shield" aria-hidden="true"></i>
                                {{ __('site.roles.assign') }}
                            </button>
                        @endcan
                    @endif
                    <a href="{{ route('employees.index') }}" class="btn btn-sm btn-outline-gray btn-block">
                        <i class="fas fa-arrow-left" aria-hidden="true"></i>
                        {{ __('site.employees.list') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    @can('roles.edit')
        @include('employees._role-modal')
    @endcan
@endsection

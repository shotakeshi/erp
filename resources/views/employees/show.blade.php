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
            <div class="d-md-flex align-items-center justify-content-between">
                <div class="media">
                    <img
                        src="{{ image_url($employee->avatar) }}"
                        class="rounded-circle thumb-xl"
                        alt="{{ $employee->full_name }}"
                    >
                    <div class="media-body align-self-center ml-3">
                        <p class="header-title mb-1 text-primary">
                            {{ $employee->full_name }}
                            @if ($status)
                                <span class="{{ $status->badgeClass() }} font-12 align-middle ml-1">{{ $status->label() }}</span>
                            @endif
                        </p>
                        <p class="text-muted mb-1">
                            <i class="fas fa-id-badge fa-fw mr-1" aria-hidden="true"></i>
                            {{ $employee->employee_id }}
                        </p>
                        <p class="text-muted mb-0">
                            <i class="fas fa-user-shield fa-fw mr-1" aria-hidden="true"></i>
                            {{ __('site.roles.role') }}: {{ $currentRole ?? __('site.roles.no_role') }}
                        </p>
                    </div>
                </div>
                @can('manageAccount', $employee)
                    <div class="d-flex flex-wrap mt-3 mt-md-0">
                        @if (! $employee->user?->is(auth()->user()))
                            @can('roles.edit')
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-primary mr-2 mb-2 mb-md-0"
                                    data-toggle="modal"
                                    data-target="#employee-role-modal"
                                >
                                    <i class="fas fa-user-shield" aria-hidden="true"></i>
                                    {{ __('site.roles.assign') }}
                                </button>
                            @endcan
                        @endif
                        @can('employees.edit')
                            <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-outline-warning mb-2 mb-md-0">
                                <i class="fas fa-edit" aria-hidden="true"></i>
                                {{ __('site.employees.edit') }}
                            </a>
                        @endcan
                    </div>
                @endcan
            </div>
        </div>
    </div>

    <ul id="employee-profile-tabs" class="nav-border nav nav-pills mb-3" role="tablist">
        <li class="nav-item">
            <a
                id="employee-overview-tab"
                class="nav-link font-weight-semibold active"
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
                    class="nav-link font-weight-semibold"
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

    @can('roles.edit')
        @include('employees._role-modal')
    @endcan
@endsection

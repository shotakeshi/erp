@push('title', __('site.dashboard'))
@extends('layouts.master')

@php
    $overviewCards = [
        ['label' => __('site.dashboard_page.total_employees'), 'count' => $employeeOverview['total'], 'icon' => 'users', 'color' => 'primary'],
        ['label' => __('site.dashboard_page.active_employees'), 'count' => $employeeOverview['active'], 'icon' => 'user-check', 'color' => 'success'],
        ['label' => __('site.dashboard_page.on_leave_employees'), 'count' => $employeeOverview['on_leave'], 'icon' => 'user-minus', 'color' => 'warning'],
        ['label' => __('site.dashboard_page.terminated_employees'), 'count' => $employeeOverview['terminated'], 'icon' => 'user-x', 'color' => 'danger'],
    ];
    $sessionBadgeClasses = [
        'full_day' => 'badge-soft-danger',
        'morning' => 'badge-soft-warning',
        'afternoon' => 'badge-soft-info',
    ];
@endphp

@section('content')
    <x-page-title :title="__('site.dashboard')" :breadcrumbs="[]" />

    <h4 class="header-title mt-0 mb-3">{{ __('site.dashboard_page.overview') }}</h4>

    <div class="row">
        @foreach ($overviewCards as $overviewCard)
            <div class="col-sm-6 col-lg-3">
                <div class="card report-card">
                    <div class="card-body">
                        <div class="row d-flex justify-content-center">
                            <div class="col-8">
                                <p class="text-dark font-weight-semibold font-14">{{ $overviewCard['label'] }}</p>
                                <h3 class="my-3">{{ $overviewCard['count'] }}</h3>
                            </div>
                            <div class="col-4 align-self-center">
                                <div class="report-main-icon bg-light-alt">
                                    <i
                                        data-feather="{{ $overviewCard['icon'] }}"
                                        class="align-self-center icon-dual-{{ $overviewCard['color'] }} icon-lg"
                                        aria-hidden="true"
                                    ></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex flex-wrap align-items-center mb-3">
        <h4 class="header-title mt-0 mb-0 mr-2">{{ __('site.dashboard_page.leave_this_week') }}</h4>
        <span class="text-muted">
            {{ $leaveWeek->first()['date']->format('d/m/Y') }} - {{ $leaveWeek->last()['date']->format('d/m/Y') }}
        </span>
    </div>

    <ul id="leave-week-tabs" class="nav nav-pills nav-border mb-3" role="tablist">
        @foreach ($leaveWeek as $dateKey => $leaveDay)
            <li class="nav-item">
                <a
                    id="leave-{{ $dateKey }}-tab"
                    @class(['nav-link', 'active' => $dateKey === $activeDate])
                    data-toggle="pill"
                    href="#leave-{{ $dateKey }}"
                    role="tab"
                    aria-controls="leave-{{ $dateKey }}"
                    aria-selected="{{ $dateKey === $activeDate ? 'true' : 'false' }}"
                >
                    {{ $leaveDay['date']->isToday() ? __('site.dashboard_page.today') : Str::ucfirst($leaveDay['date']->translatedFormat('l')) }}
                    {{ $leaveDay['date']->format('d/m') }}
                    <span class="text-muted">({{ $leaveDay['employee_count'] }})</span>
                </a>
            </li>
        @endforeach
    </ul>

    <div class="tab-content">
        @foreach ($leaveWeek as $dateKey => $leaveDay)
            <div
                id="leave-{{ $dateKey }}"
                @class(['tab-pane fade', 'show active' => $dateKey === $activeDate])
                role="tabpanel"
                aria-labelledby="leave-{{ $dateKey }}-tab"
            >
                <div class="row">
                    @forelse ($leaveDay['teams'] as $team)
                        <div class="col-md-6 col-xl-4">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <span class="font-weight-semibold text-truncate mr-2">
                                        {{ $team['name'] ?? __('site.dashboard_page.no_team') }}
                                    </span>
                                    <span class="badge badge-soft-primary text-nowrap">
                                        {{ trans_choice('site.dashboard_page.people_count', $team['employees']->count(), ['count' => $team['employees']->count()]) }}
                                    </span>
                                </div>
                                <ul class="list-group list-group-flush">
                                    @foreach ($team['employees'] as $leaveEmployee)
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <span class="text-truncate mr-2">{{ $leaveEmployee['name'] }}</span>
                                            <span class="badge {{ $sessionBadgeClasses[$leaveEmployee['session']] }} text-nowrap">
                                                {{ __('site.leave_applications.'.$leaveEmployee['session']) }}
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body text-center text-muted py-4">
                                    <i class="fas fa-user-check d-block font-20 mb-2" aria-hidden="true"></i>
                                    {{ __('site.dashboard_page.leave_day_empty') }}
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>

                @if ($leaveDay['employee_count'] > 0)
                    <div class="card">
                        <div class="card-body py-3 font-weight-semibold">
                            {{ __('site.dashboard_page.leave_day_total', ['count' => $leaveDay['employee_count']]) }}
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
@endsection

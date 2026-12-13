@push('title', $isEditing ? __('site.leave_balances.adjust') : __('site.leave_balances.history'))
@extends('layouts.master')

@php
    $avatarColors = [
        'bg-soft-primary',
        'bg-soft-pink',
        'bg-soft-warning',
        'bg-soft-success',
        'bg-soft-info',
        'bg-soft-purple',
    ];
@endphp

@section('content')
    <x-page-title
        :title="$isEditing ? __('site.leave_balances.adjust') : __('site.leave_balances.history')"
        :breadcrumbs="[
            ['title' => __('site.leave_balances.title'), 'url' => route('leave-balances.index')],
            ['title' => $employee->full_name],
        ]"
    />

    <div class="card">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="media">
                        <img
                            src="{{ image_url($employee->avatar) }}"
                            class="rounded-circle thumb-lg"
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
                <div class="col-md-6 mt-3 mt-md-0">
                    <div class="d-flex flex-wrap align-items-center justify-content-md-end">
{{--                        <form--}}
{{--                            class="d-flex align-items-center mr-2"--}}
{{--                            action="{{ route($isEditing ? 'leave-balances.edit' : 'leave-balances.show', $employee) }}"--}}
{{--                            method="GET"--}}
{{--                        >--}}
{{--                            <div class="mr-2">--}}
{{--                                <x-form.select--}}
{{--                                    id="filter-year"--}}
{{--                                    name="year"--}}
{{--                                    :options="$years"--}}
{{--                                    :selected="$year"--}}
{{--                                    :aria-label="__('site.leave_balances.year')"--}}
{{--                                    required--}}
{{--                                />--}}
{{--                            </div>--}}
{{--                            <button type="submit" class="btn btn-outline-gray">--}}
{{--                                {{ __('common.button.filter') }}--}}
{{--                            </button>--}}
{{--                        </form>--}}
                        @if(! $isEditing && $leaveTypes->isNotEmpty())
                            <x-action-button
                                :href="route('leave-balances.edit', [$employee, 'year' => $year])"
                                type="warning"
                                icon="fas fa-edit"
                            >
                                {{ __('site.leave_balances.adjust') }}
                            </x-action-button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($isEditing && $leaveTypes->isNotEmpty())
        <form
            class="form-horizontal form-material mb-0"
            action="{{ route('leave-balances.update', $employee) }}"
            method="POST"
        >
            @csrf
            @method('PUT')
            <input type="hidden" name="year" value="{{ $year }}">
            <div class="card">
                <div class="card-header">
                    {{ __('site.leave_balances.adjust_title') }} {{ $year }}
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <x-form.select
                                    name="leave_type_id"
                                    :label="__('site.leave_balances.leave_type')"
                                    :options="$leaveTypes"
                                    required
                                />
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <x-form.select
                                    name="transaction_type"
                                    :label="__('site.leave_balances.transaction_type')"
                                    :options="$transactionTypes"
                                    required
                                />
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <x-form.input
                                    name="days"
                                    type="number"
                                    :label="__('site.leave_balances.days')"
                                    :help="__('site.leave_balances.days_help')"
                                    min="-99"
                                    max="99"
                                    step="0.5"
                                    required
                                />
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <x-form.textarea
                                    name="note"
                                    :label="__('site.leave_balances.note')"
                                    :placeholder="__('site.leave_balances.note_eg')"
                                    :description="__('site.leave_balances.note_help')"
                                />
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-0">
                        <x-form-actions
                            :show-reset="false"
                            :url-cancel="route('leave-balances.show', [$employee, 'year' => $year])"
                        />
                    </div>
                </div>
            </div>
        </form>
    @endif

    <div class="row">
        <div class="col-lg-4">
            <div class="row">
                @forelse($summaries as $summary)
                    <div class="col-sm-6 col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <span class="avatar-box thumb-lg d-inline-block mb-3">
                                    <span class="avatar-title rounded-circle font-18 {{ $avatarColors[$loop->index % count($avatarColors)] }}">
                                        {{ $summary->code }}
                                    </span>
                                </span>
                                @include('leave-balances._summary', [
                                    'summary' => $summary,
                                    'leaveType' => $summary,
                                ])
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body text-center text-muted">
                                {{ __('site.leave_balances.no_leave_types') }}
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="col-lg-8">
            @include('leave-balances._history', ['transactions' => $transactions])
        </div>
    </div>
@endsection

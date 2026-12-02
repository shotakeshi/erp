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
            ['title' => __('site.leave_balances.title'), 'url' => route('leave-balances.index', ['leave_type_id' => $selectedLeaveType?->id])],
            ['title' => $employee->full_name],
        ]"
    />

    <div class="card">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="media">
                        <img
                            src="{{ image_url($employee->avatar) }}"
                            class="rounded-circle thumb-lg"
                            alt="{{ $employee->full_name }}"
                        >
                        <div class="media-body align-self-center ml-3">
                            <p class="font-14 font-weight-bold mb-0">{{ $employee->full_name }}</p>
                            <p class="mb-0 font-12 text-muted">{{ $employee->employee_id }}</p>
                            <p class="mb-0 font-12 text-muted text-break">{{ $employee->email }}</p>
                        </div>
                    </div>
                </div>
                @if(! $isEditing && $leaveTypes->isNotEmpty())
                    <div class="col-md-4 text-md-right mt-3 mt-md-0">
                        <x-action-button
                            :href="route('leave-balances.edit', [$employee, 'leave_type_id' => $selectedLeaveType?->id])"
                            type="warning"
                            icon="fas fa-edit"
                        >
                            {{ __('site.leave_balances.adjust') }}
                        </x-action-button>
                    </div>
                @endif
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
            <div class="card">
                <div class="card-header">
                    {{ __('site.leave_balances.adjust_title') }}
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <x-form.select
                                    name="leave_type_id"
                                    :label="__('site.leave_balances.leave_type')"
                                    :options="$leaveTypes"
                                    :selected="$selectedLeaveType?->id"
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
                            :url-cancel="route('leave-balances.show', [$employee, 'leave_type_id' => $selectedLeaveType?->id])"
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

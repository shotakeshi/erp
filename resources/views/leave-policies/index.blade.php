@push('title', __('site.leave_policies.title'))
@extends('layouts.master')

@php
    $isEditing = $leavePolicy->exists;
    $showForm = $isEditing || auth()->user()->can('leave_policies.create');
@endphp

@section('content')
    <x-page-title
        :title="__('site.leave_policies.title')"
        :breadcrumbs="[
            ['title' => __('site.leave_policies.title'), 'url' => route('leave-policies.index')],
            ['title' => __('site.leave_policies.list')],
        ]"
    />

    <div class="row">
        @if ($showForm)
            <div class="col-lg-4">
                <form class="form-horizontal form-material mb-0"
                    action="{{ $isEditing ? route('leave-policies.update', $leavePolicy) : route('leave-policies.store') }}"
                    method="POST"
                >
                    @csrf
                    @if($isEditing)
                        @method('PUT')
                    @endif
                    <div class="card">
                        <div class="card-header">
                            {{ $isEditing ? __('site.leave_policies.edit') : __('site.leave_policies.add') }}
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <x-form.select
                                    name="leave_type_id"
                                    :label="__('site.leave_policies.leave_type')"
                                    :options="$leaveTypes"
                                    :selected="$leavePolicy->leave_type_id"
                                    required
                                />
                            </div>
                            <div class="form-group">
                                <x-form.input
                                    name="name"
                                    :value="$leavePolicy->name"
                                    :label="__('site.leave_policies.name')"
                                    :placeholder="__('site.leave_policies.name_eg')"
                                    required
                                />
                            </div>
                            <div class="form-group">
                                <x-form.textarea
                                    name="description"
                                    :value="$leavePolicy->description"
                                    :label="__('site.leave_policies.description')"
                                    :placeholder="__('site.leave_policies.description_eg')"
                                    rows="3"
                                />
                            </div>
                            <div class="form-group">
                                <ul class="list-group">
                                    <li class="list-group-item">
                                        <div class="custom-control custom-switch switch-success">
                                            <input type="hidden" name="is_accrual_enabled" value="0">
                                            <input
                                                id="is_accrual_enabled"
                                                name="is_accrual_enabled"
                                                type="checkbox"
                                                class="custom-control-input"
                                                value="1"
                                                @checked(old('is_accrual_enabled', $leavePolicy->is_accrual_enabled))
                                            >
                                            <label class="custom-control-label" for="is_accrual_enabled">
                                                {{ __('site.leave_policies.is_accrual_enabled') }}
                                                <small class="d-block text-muted">{{ __('site.leave_policies.is_accrual_enabled_help') }}</small>
                                            </label>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div
                                id="accrual-fields"
                                @class([
                                    'form-group row',
                                    'd-none' => ! old('is_accrual_enabled', $leavePolicy->is_accrual_enabled),
                                ])
                            >
                                <div class="col-sm-6 mb-3 mb-sm-0">
                                    <x-form.input
                                        name="accrual_days"
                                        type="number"
                                        :value="$leavePolicy->accrual_days"
                                        :label="__('site.leave_policies.accrual_days')"
                                        min="0"
                                        step="1"
                                    />
                                </div>
                                <div class="col-sm-6">
                                    <x-form.select
                                        name="accrual_frequency"
                                        :label="__('site.leave_policies.accrual_frequency')"
                                        :options="\App\Enums\LeaveAccrualFrequency::options()"
                                        :selected="$leavePolicy->accrual_frequency?->value"
                                    />
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-6 mb-3 mb-sm-0">
                                    <x-form.datepicker
                                        name="effective_from"
                                        :value="$leavePolicy->effective_from?->format('d/m/Y')"
                                        :label="__('site.leave_policies.effective_from')"
                                        required
                                    />
                                </div>
                                <div class="col-sm-6">
                                    <x-form.datepicker
                                        name="effective_to"
                                        :value="$leavePolicy->effective_to?->format('d/m/Y')"
                                        :label="__('site.leave_policies.effective_to')"
                                    />
                                </div>
                            </div>
                            <div class="form-group mb-0">
                                <x-form-actions />
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif

        <div @class(['col-lg-8' => $showForm, 'col-lg-12' => ! $showForm])>
            <div class="card">
                <div class="card-body">
                    @include('leave-policies._table', ['leavePolicies' => $leavePolicies])
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <link href="{{ asset('plugins/daterangepicker/daterangepicker.css') }}" rel="stylesheet">
    <link href="{{ asset('plugins/sweet-alert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css">
@endpush

@push('scripts')
    <script src="{{ asset('plugins/moment/moment.js') }}"></script>
    <script src="{{ asset('plugins/daterangepicker/daterangepicker.js') }}"></script>
    <script src="{{ asset('plugins/sweet-alert2/sweetalert2.min.js') }}"></script>
    <script>
        $(function () {
            $('#is_accrual_enabled').on('change', function () {
                $('#accrual-fields').toggleClass('d-none', ! this.checked);
            });
        });
    </script>
@endpush

@push('title', __('site.leave_types.title'))
@extends('layouts.master')

@php
    $isEditing = $leaveType->exists;
    $showForm = $isEditing || auth()->user()->can('leave_types.create');
    $switches = [
        'is_active',
        'is_paid',
        'allow_half_day',
        'deduct_from_balance',
        'is_carry_forward',
    ];
@endphp

@section('content')
    <x-page-title
        :title="__('site.leave_types.title')"
        :breadcrumbs="[
            ['title' => __('site.leave_types.title'), 'url' => route('leave-types.index')],
            ['title' => __('site.leave_types.list')],
        ]"
    />

    <div class="row">
        @if ($showForm)
            <div class="col-lg-4">
                <form class="form-horizontal form-material mb-0"
                    action="{{ $isEditing ? route('leave-types.update', $leaveType) : route('leave-types.store') }}"
                    method="POST"
                >
                    @csrf
                    @if($isEditing)
                        @method('PUT')
                    @endif
                    <div class="card">
                        <div class="card-header">
                            {{ $isEditing ? __('site.leave_types.edit') : __('site.leave_types.add') }}
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <x-form.input
                                    name="name"
                                    :value="$leaveType->name"
                                    :label="__('site.leave_types.name')"
                                    :placeholder="__('site.leave_types.name_eg')"
                                    required
                                />
                            </div>
                            <div class="form-group">
                                <x-form.input
                                    name="code"
                                    :value="$leaveType->code"
                                    :label="__('site.leave_types.code')"
                                    :placeholder="__('site.leave_types.code_eg')"
                                    maxlength="50"
                                    required
                                />
                            </div>
                            <div class="form-group">
                                <x-form.textarea
                                    name="description"
                                    :value="$leaveType->description"
                                    :label="__('site.leave_types.description')"
                                    :placeholder="__('site.leave_types.description_eg')"
                                    rows="3"
                                />
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-6 col-lg-12 mb-3 mb-sm-0 mb-lg-3">
                                    <x-form.input
                                        name="max_days_per_year"
                                        type="number"
                                        :value="$leaveType->max_days_per_year"
                                        :label="__('site.leave_types.max_days_per_year')"
                                        :placeholder="__('site.leave_types.unlimited')"
                                        :help="__('site.leave_types.max_days_per_year_help')"
                                        min="0"
                                        step="1"
                                    />
                                </div>
                                <div class="col-sm-6 col-lg-12">
                                    <x-form.input
                                        name="max_carry_forward"
                                        type="number"
                                        :value="$leaveType->max_carry_forward"
                                        :label="__('site.leave_types.max_carry_forward')"
                                        min="0"
                                        step="0.5"
                                    />
                                </div>
                            </div>
                            <ul class="list-group">
                                @foreach($switches as $name)
                                    <li class="list-group-item">
                                        <div class="custom-control custom-switch switch-success">
                                            <input type="hidden" name="{{ $name }}" value="0">
                                            <input
                                                id="{{ $name }}"
                                                name="{{ $name }}"
                                                type="checkbox"
                                                class="custom-control-input"
                                                value="1"
                                                @checked(old($name, $leaveType->{$name}))
                                            >
                                            <label class="custom-control-label" for="{{ $name }}">
                                                {{ __("site.leave_types.{$name}") }}
                                                <small class="d-block text-muted">{{ __("site.leave_types.{$name}_help") }}</small>
                                            </label>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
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
                    @include('leave-types._table', ['leaveTypes' => $leaveTypes])
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <link href="{{ asset('plugins/sweet-alert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css">
@endpush

@push('scripts')
    <script src="{{ asset('plugins/sweet-alert2/sweetalert2.min.js') }}"></script>
@endpush

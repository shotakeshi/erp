@push('title', __('site.leave_applications.title'))
@extends('layouts.master')

@php
    $rejectHasErrors = $errors->has('rejection_reason') && old('reject_leave_application_id');
    $applyLeaveHasErrors = old('leave_type_id') !== null
        || $errors->hasAny([
            'employee_id',
            'team_id',
            'leave_type_id',
            'start_date', 'end_date',
            'is_half_day',
            'half_day_session',
            'reason'
        ]);
@endphp

@section('content')
    <x-page-title
        :title="__('site.leave_applications.title')"
        :breadcrumbs="[
            ['title' => __('site.leave_applications.title'), 'url' => route('leave-applications.index')],
            ['title' => __('site.leave_applications.list')],
        ]"
    />
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <button
                                type="button"
                                class="btn btn-outline-primary waves-effect waves-light mr-2 btn-sm"
                                data-toggle="collapse"
                                data-target="#apply-leave"
                                aria-controls="apply-leave"
                                aria-expanded="{{ $applyLeaveHasErrors }}"
                            >
                                <i class="fas fa-plus me-1" aria-hidden="true"></i> {{ __('site.leave_applications.apply') }}
                            </button>
                        </div>
                        <div class="col-lg-6 text-lg-right mt-2 mt-lg-0">
                            <a href="{{ route('leave-types.index') }}" class="btn btn-outline-gray">
                                <i class="fas fa-tags" aria-hidden="true"></i> {{ __('site.leave_types.title') }}
                            </a>
                        </div>
                    </div>
                    @include('leave-applications._filter', ['action' => route('leave-applications.index')])
                </div>
            </div>
        </div>
    </div>


    <div id="apply-leave" @class(['collapse', 'show' => $applyLeaveHasErrors])>
        <form class="form-horizontal form-material mb-0" action="{{ route('leave-applications.store') }}" method="POST">
            @csrf
            <div class="card">
                <div class="card-header">
                    {{ __('site.leave_applications.apply_title') }}
                </div>
                <div class="card-body">
                    <div class="form-group row">
                        <div class="col-lg-4 mb-3 mb-lg-0">
                            <x-form.select
                                name="employee_id"
                                :label="__('site.leave_applications.employee')"
                                :options="$employees"
                                option-label="employee_id_full_name"
                                :placeholder="__('site.leave_applications.select_employee')"
                                required
                            />
                        </div>
                        <div class="col-lg-4 mb-3 mb-lg-0">
                            <x-form.select
                                name="team_id"
                                :label="__('site.leave_applications.team')"
                                :options="$teams"
                                :placeholder="__('site.leave_applications.select_team')"
                            />
                        </div>
                        <div class="col-lg-4">
                            <x-form.label for="leave_type_id" :required="true">
                                {{ __('site.leave_applications.leave_type') }}
                            </x-form.label>
                            <select
                                id="leave_type_id"
                                name="leave_type_id"
                                @class(['form-control', 'is-invalid' => $errors->has('leave_type_id')])
                                required
                            >
                                @foreach($leaveTypes as $leaveType)
                                    <option
                                        value="{{ $leaveType->id }}"
                                        data-allow-half-day="{{ (int) $leaveType->allow_half_day }}"
                                        @selected(old('leave_type_id') == $leaveType->id)
                                    >
                                        {{ $leaveType->name }}
                                        @if($leaveType->max_days_per_year !== null)
                                            ({{ __('site.leave_applications.days_per_year', ['days' => (float) $leaveType->max_days_per_year]) }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            <x-form.error name="leave_type_id" />
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-lg-4 mb-3 mb-lg-0">
                            <x-form.datepicker
                                name="start_date"
                                :label="__('site.leave_applications.start_date')"
                                required
                            />
                        </div>
                        <div class="col-lg-4 mb-3 mb-lg-0">
                            <x-form.datepicker
                                name="end_date"
                                :label="__('site.leave_applications.end_date')"
                                required
                            />
                        </div>
                        <div id="half-day-fields" class="col-lg-4">
                            <x-form.label for="is_half_day">
                                {{ __('site.leave_applications.half_day_question') }}
                            </x-form.label>
                            <div class="d-flex align-items-center">
                                <input type="hidden" name="is_half_day" value="0">
                                <div class="custom-control custom-checkbox mr-3">
                                    <input
                                        id="is_half_day"
                                        name="is_half_day"
                                        type="checkbox"
                                        class="custom-control-input"
                                        value="1"
                                        @checked(old('is_half_day'))
                                    >
                                    <label class="custom-control-label" for="is_half_day">
                                        {{ __('site.leave_applications.half_day') }}
                                    </label>
                                </div>
                                <select
                                    id="half_day_session"
                                    name="half_day_session"
                                    @class(['form-control w-auto', 'd-none' => ! old('is_half_day')])
                                    aria-label="{{ __('site.leave_applications.half_day_session') }}"
                                >
                                    <option value="morning" @selected(old('half_day_session') === 'morning')>
                                        {{ __('site.leave_applications.morning') }}
                                    </option>
                                    <option value="afternoon" @selected(old('half_day_session') === 'afternoon')>
                                        {{ __('site.leave_applications.afternoon') }}
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <x-form.textarea
                            name="reason"
                            :label="__('site.leave_applications.reason')"
                            :placeholder="__('site.leave_applications.reason_eg')"
                            rows="3"
                            required
                        />
                    </div>
                    <div class="form-group mb-0 clearfix">
                        <button
                            type="submit"
                            class="btn btn-primary waves-effect waves-light btn-sm px-4 mt-3 float-right mb-0 ml-2"
                        >
                            <i class="fas fa-save" aria-hidden="true"></i>
                            {{ __('site.leave_applications.submit') }}
                        </button>
                        <button
                            type="button"
                            class="btn btn-outline-warning waves-effect waves-light btn-sm px-4 mt-3 float-left"
                            data-toggle="collapse"
                            data-target="#apply-leave"
                        >
                            <i class="fas fa-arrow-left" aria-hidden="true"></i> {{ __('common.button.cancel') }}
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @include('leave-applications._tabs')

    <div class="card">
        <div class="card-body">
            @include('leave-applications._table', ['leaveApplications' => $leaveApplications])
            <x-pagination :paginator="$leaveApplications" />
        </div>
    </div>
    <div
        id="reject-leave-modal"
        class="modal fade"
        tabindex="-1"
        role="dialog"
        data-reopen="{{ $rejectHasErrors }}"
        aria-labelledby="reject-leave-modal-title"
        aria-hidden="true"
    >
        <div class="modal-dialog" role="document">
            <form
                class="modal-content"
                action="{{ $rejectHasErrors ? route('leave-applications.reject', old('reject_leave_application_id')) : '' }}"
                method="POST"
            >
                @csrf
                @method('PATCH')
                <input type="hidden" name="reject_leave_application_id" value="{{ old('reject_leave_application_id') }}">
                <div class="modal-header">
                    <div>
                        <h5 id="reject-leave-modal-title" class="modal-title">
                            {{ __('site.leave_applications.reject_title') }}
                        </h5>
                        <p class="text-muted mb-0" data-reject-employee>{{ old('reject_employee') }}</p>
                        <input type="hidden" name="reject_employee" value="{{ old('reject_employee') }}">
                    </div>
                    <button
                        type="button"
                        class="close"
                        data-dismiss="modal"
                        aria-label="{{ __('common.button.cancel') }}"
                    >
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <x-form.textarea
                        name="rejection_reason"
                        :label="__('site.leave_applications.rejection_reason')"
                        :placeholder="__('site.leave_applications.rejection_reason_eg')"
                        rows="4"
                        required
                    />
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-gray" data-dismiss="modal">
                        {{ __('common.button.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="fas fa-times mr-1" aria-hidden="true"></i> {{ __('site.leave_applications.reject') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('css')
    <link href="{{ asset('plugins/daterangepicker/daterangepicker.css') }}" rel="stylesheet">
    <link href="{{ asset('plugins/sweet-alert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('plugins/select2/select2.min.css') }}" rel="stylesheet" type="text/css">
@endpush

@push('scripts')
    <script src="{{ asset('plugins/moment/moment.js') }}"></script>
    <script src="{{ asset('plugins/daterangepicker/daterangepicker.js') }}"></script>
    <script src="{{ asset('plugins/select2/select2.min.js') }}"></script>
    <script src="{{ asset('plugins/sweet-alert2/sweetalert2.min.js') }}"></script>
    <script>
        $(function () {
            $('#filter-employee-id').select2({
                width: '100%',
                allowClear: true,
                placeholder: $('#filter-employee-id').data('placeholder'),
            });

            const $rejectModal = $('#reject-leave-modal');
            $rejectModal.on('show.bs.modal', function (event) {
                const $trigger = $(event.relatedTarget);

                if (! $trigger.length) {
                    return;
                }

                $rejectModal.find('form').attr('action', $trigger.data('action'));
                $rejectModal.find('[name="reject_leave_application_id"]').val($trigger.data('leave-application-id'));
                $rejectModal.find('[name="reject_employee"]').val($trigger.data('employee'));
                $rejectModal.find('[data-reject-employee]').text($trigger.data('employee'));
                $rejectModal.find('[name="rejection_reason"]').val('').removeClass('is-invalid');
            });

            if ($rejectModal.data('reopen') === true) {
                $rejectModal.modal('show');
            }

            const $leaveType = $('#leave_type_id');
            const $halfDayCheckbox = $('#is_half_day');
            const $halfDaySession = $('#half_day_session');

            function syncHalfDay() {
                const allowsHalfDay = $leaveType.find(':selected').data('allow-half-day');

                $('#half-day-fields').toggleClass('d-none', !allowsHalfDay);

                if (!allowsHalfDay) {
                    $halfDayCheckbox.prop('checked', false);
                }

                $halfDaySession.toggleClass('d-none', ! $halfDayCheckbox.is(':checked'));
            }

            $leaveType.on('change', syncHalfDay);
            $halfDayCheckbox.on('change', syncHalfDay);
            syncHalfDay();
        });
    </script>
@endpush

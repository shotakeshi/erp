@push('title', __('site.leave_applications.title'))
@extends('layouts.master')

@php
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
                            @can('create', \App\Models\LeaveApplication::class)
                                <button
                                    type="button"
                                    class="btn btn-outline-primary waves-effect waves-light mr-2 btn-sm"
                                    data-toggle="collapse"
                                    data-target="#apply-leave"
                                    aria-controls="apply-leave"
                                    aria-expanded="{{ $applyLeaveHasErrors }}"
                                >
                                    <i class="fas fa-plus mr-1" aria-hidden="true"></i> {{ __('site.leave_applications.apply') }}
                                </button>
                            @endcan
                        </div>
                        <div class="col-lg-6 text-lg-right mt-2 mt-lg-0">
                            @can('leave_types.view')
                                <a href="{{ route('leave-types.index') }}" class="btn btn-outline-gray">
                                    <i class="fas fa-tags" aria-hidden="true"></i> {{ __('site.leave_types.title') }}
                                </a>
                            @endcan
                        </div>
                    </div>
                    @include('leave-applications._filter', ['action' => route('leave-applications.index')])
                </div>
            </div>
        </div>
    </div>

    <div id="apply-leave" @class(['collapse', 'show' => $applyLeaveHasErrors])>
        <form
            id="apply-leave-form"
            class="form-horizontal form-material mb-0"
            action="{{ route('leave-applications.store') }}"
            method="POST"
        >
            @csrf
            <div class="card">
                <div class="card-header">
                    {{ __('site.leave_applications.apply_title') }}
                </div>
                <div class="card-body">
                    <div class="form-group row">
                        <div class="col-lg-4 mb-3 mb-lg-0">
                            <x-form.select
                                id="form-employee-id"
                                name="employee_id"
                                :label="__('site.leave_applications.employee')"
                                :options="$applicants"
                                option-label="employee_id_full_name"
                                :placeholder="__('site.leave_applications.select_employee')"
                                required
                            />
                        </div>
                        <div class="col-lg-4 mb-3 mb-lg-0">
                            <x-form.select
                                name="team_id"
                                data-placeholder="-- {{ __('site.select') }} --"
                                :label="__('site.leave_applications.team')"
                                :options="$teams"
                                required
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
                            class="btn btn-primary waves-effect waves-light btn-sm px-4 mt-3 float-right ml-2"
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

    @include('leave-applications._reject-modal')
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
    <script type="application/json" data-team-options-by-employee>@json($teamOptionsByEmployee)</script>
    <script>
        $(function () {
            $('#filter-employee-id').select2({
                width: '100%',
                allowClear: true,
                placeholder: $('#filter-employee-id').data('placeholder'),
            });

            $('#form-employee-id').select2({
                width: '100%',
                allowClear: true,
            });

            const teamOptionsByEmployee = JSON.parse($('[data-team-options-by-employee]').text());
            const $employee = $('#form-employee-id');
            const $team = $('#team_id');
            const $teamOptions = $team.children('option').clone();

            // Offer only the teams the selected employee currently belongs to.
            function syncTeams() {
                const teamIds = (teamOptionsByEmployee[$employee.val()] || []).map(String);
                const $options = $teamOptions.filter(function () {
                    return teamIds.includes(this.value);
                }).clone();
                const optionValues = $options.map(function () {
                    return this.value;
                }).get();
                const selectedTeamId = $team.val();

                $team.empty()
                    .append(new Option($team.data('placeholder'), ''))
                    .append($options);

                if (optionValues.includes(selectedTeamId)) {
                    $team.val(selectedTeamId);
                } else {
                    $team.val(optionValues.length === 1 ? optionValues[0] : '');
                }
            }

            $employee.on('change', syncTeams);
            syncTeams();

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

            // Prevent a double submit from creating the same application twice.
            $('#apply-leave-form').on('submit', function () {
                $(this).find('[type="submit"]').prop('disabled', true);
            });
        });
    </script>
@endpush

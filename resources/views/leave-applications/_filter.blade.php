@php
    $hasFilters = collect(
        request()
        ->only(['employee_id', 'team_id', 'leave_type_id', 'start_date', 'end_date']))
        ->filter()
        ->isNotEmpty();
@endphp

<form action="{{ $action }}" method="GET" class="mt-3">
    @if(request()->filled('status'))
        <input type="hidden" name="status" value="{{ request('status') }}">
    @endif
    @if(request()->boolean('pending_my_approval'))
        <input type="hidden" name="pending_my_approval" value="1">
    @endif
    @if(request()->boolean('mine'))
        <input type="hidden" name="mine" value="1">
    @endif
    <div class="row">
        <div class="col-lg-4">
            <x-form.input
                name="search"
                :placeholder="__('site.leave_applications.search_placeholder')"
                :value="request('search')"
                :aria-label="__('common.button.search')"
            />
        </div>
        <div class="col-lg-8 mt-3 mt-lg-0">
            <button type="submit" class="btn btn-outline-gray mr-3">
                {{ __('common.button.search') }}
            </button>
            <a href="{{ $action }}" class="btn btn-outline-danger mr-3">
                {{ __('common.button.reset') }}
            </a>
            <button
                type="button"
                class="btn btn-outline-gray float-right"
                data-toggle="collapse"
                data-target="#leave-application-filter"
                aria-expanded="{{ $hasFilters}}"
                aria-controls="leave-application-filter"
            >
                <i class="ti ti-filter" aria-hidden="true"></i> {{ __('common.button.filter') }}
            </button>
        </div>
        <div class="col-lg-12">
            <div id="leave-application-filter" @class(['collapse', 'show' => $hasFilters])>
                <hr>
                <div class="row mt-3">
                    <div class="col-lg-3 mb-3 mb-lg-0">
                        <x-form.select
                            id="filter-employee-id"
                            name="employee_id"
                            :label="__('site.leave_applications.employee')"
                            :placeholder="__('site.leave_applications.all_employees')"
                            :options="$employees"
                            option-label="employee_id_full_name"
                            :selected="request('employee_id')"
                            :data-placeholder="__('site.leave_applications.all_employees')"
                        />
                    </div>
                    <div class="col-lg-2 mb-3 mb-lg-0">
                        <x-form.select
                            id="filter-team-id"
                            name="team_id"
                            :label="__('site.leave_applications.team')"
                            :placeholder="__('site.leave_applications.all_teams')"
                            :options="$teams"
                            :selected="request('team_id')"
                        />
                    </div>
                    <div class="col-lg-3 mb-3 mb-lg-0">
                        <x-form.select
                            id="filter-leave-type-id"
                            name="leave_type_id"
                            :label="__('site.leave_applications.leave_type')"
                            :placeholder="__('site.leave_applications.all_leave_types')"
                            :options="$filterLeaveTypes"
                            :selected="request('leave_type_id')"
                        />
                    </div>
                    <div class="col-lg-2 mb-3 mb-lg-0">
                        <x-form.datepicker
                            id="filter-start-date"
                            name="start_date"
                            :label="__('site.leave_applications.start_from')"
                            :value="request('start_date')"
                            :with-validation="false"
                            autocomplete="off"
                        />
                    </div>
                    <div class="col-lg-2">
                        <x-form.datepicker
                            id="filter-end-date"
                            name="end_date"
                            :label="__('site.leave_applications.end_to')"
                            :value="request('end_date')"
                            :with-validation="false"
                            autocomplete="off"
                        />
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

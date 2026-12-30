@push('title', __('site.leave_applications.title'))
@extends('layouts.master')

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
                                <x-action-button
                                    :href="route('leave-applications.create')"
                                    type="primary"
                                    icon="fas fa-plus"
                                >
                                    {{ __('site.leave_applications.apply') }}
                                </x-action-button>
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
    <script>
        $(function () {
            $('#filter-employee-id').select2({
                width: '100%',
                allowClear: true,
                placeholder: $('#filter-employee-id').data('placeholder'),
            });
        });
    </script>
@endpush

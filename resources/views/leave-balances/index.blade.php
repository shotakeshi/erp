@push('title', __('site.leave_balances.title'))
@extends('layouts.master')

@section('content')
    <x-page-title
        :title="__('site.leave_balances.title')"
        :breadcrumbs="[
            ['title' => __('site.leave_balances.title'), 'url' => route('leave-balances.index')],
            ['title' => __('site.leave_balances.list')],
        ]"
    />

    @if($leaveType === null)
        <div class="card">
            <div class="card-body text-center text-muted">
                <p class="mb-3">{{ __('site.leave_balances.no_leave_types') }}</p>
                @can('leave_types.view')
                    <x-action-button
                        :href="route('leave-types.index')"
                        type="gray"
                        icon="fas fa-tags"
                    >
                        {{ __('site.leave_types.title') }}
                    </x-action-button>
                @endcan
            </div>
        </div>
    @else
        <div class="card">
            <div class="card-body">
                <form action="{{ route('leave-balances.index') }}" method="GET">
                    <div class="row">
                        <div class="col-lg-4">
                            <x-form.input
                                name="search"
                                :placeholder="__('site.leave_balances.search_placeholder')"
                                :value="request('search')"
                                :aria-label="__('common.button.search')"
                            />
                        </div>
                        <div class="col-lg-3 mt-3 mt-lg-0">
                            <x-form.select
                                id="filter-leave-type-id"
                                name="leave_type_id"
                                :options="$leaveTypes"
                                :selected="$leaveType->id"
                                :aria-label="__('site.leave_balances.leave_type')"
                                required
                            />
                        </div>
                        <div class="col-lg-2 mt-3 mt-lg-0">
                            <x-form.select
                                id="filter-year"
                                name="year"
                                :options="$years"
                                :selected="$year"
                                :aria-label="__('site.leave_balances.year')"
                                required
                            />
                        </div>
                        <div class="col-lg-3 mt-3 mt-lg-0">
                            <button type="submit" class="btn btn-outline-gray mr-2">
                                {{ __('common.button.search') }}
                            </button>
                            <a href="{{ route('leave-balances.index') }}" class="btn btn-outline-danger">
                                {{ __('common.button.reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0 table-centered table-stack-sm">
                        <thead class="bg-light">
                            <tr>
                                <th>{{ __('site.leave_balances.employee') }}</th>
                                <th class="text-nowrap">{{ __('site.leave_balances.balance') }}</th>
                                <th class="text-nowrap">{{ __('site.leave_balances.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($employees as $employee)
                                <tr>
                                    <td>
                                        <div class="media">
                                            <img
                                                src="{{ image_url($employee->avatar) }}"
                                                class="rounded-circle thumb-md"
                                                alt="{{ $employee->full_name }}"
                                            >
                                            <div class="media-body align-self-center ml-3">
                                                <p class="font-14 font-weight-bold mb-0">{{ $employee->full_name }}</p>
                                                <p class="mb-0 font-12 text-muted">{{ $employee->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="{{ __('site.leave_balances.balance') }}">
                                        @include('leave-balances._summary', [
                                            'summary' => $employee,
                                            'leaveType' => $leaveType,
                                        ])
                                    </td>
                                    <td class="text-nowrap">
                                        <div class="d-flex flex-wrap flex-md-column align-items-start">
                                            <div class="mb-2">
                                                <x-action-button
                                                    :href="route('leave-balances.show', [$employee, 'year' => $year])"
                                                    type="info"
                                                    icon="fas fa-history"
                                                >
                                                    {{ __('site.leave_balances.view_history') }}
                                                </x-action-button>
                                            </div>
                                            @can('leave_balances.edit')
                                                <x-action-button
                                                    :href="route('leave-balances.edit', [$employee, 'year' => $year])"
                                                    type="warning"
                                                    icon="fas fa-edit"
                                                >
                                                    {{ __('site.leave_balances.adjust') }}
                                                </x-action-button>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">{{ __('site.leave_balances.empty') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <x-pagination :paginator="$employees" />
            </div>
        </div>
    @endif
@endsection

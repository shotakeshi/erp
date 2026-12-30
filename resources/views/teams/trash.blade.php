@push('title', __('site.teams.title'))
@extends('layouts.master')

@section('content')
    <x-page-title
        title="{{ __('site.teams.title') }}"
        :breadcrumbs="[
            ['title' => __('site.teams.title'), 'url' => route('teams.index')],
            ['title' => __('common.button.list_of_trash')],
        ]"
    />

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <a href="{{ route('teams.index') }}" class="btn btn-sm btn-outline-gray">
                        <i class="fas fa-arrow-left mr-1" aria-hidden="true"></i>
                        {{ __('site.teams.back_to_list') }}
                    </a>

                    <form action="{{ route('teams.trash') }}" method="GET" class="mt-3">
                        <div class="row">
                            <div class="col-lg-4">
                                <x-form.input
                                    name="search"
                                    :value="request('search')"
                                    placeholder="{{ __('site.teams.search_placeholder') }}"
                                />
                            </div>
                            <div class="col-lg-8 mt-3 mt-lg-0">
                                <button type="submit" class="btn btn-outline-gray mr-3">
                                    {{ __('common.button.search') }}
                                </button>
                                <a href="{{ route('teams.trash') }}" class="btn btn-outline-danger">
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
                        <table class="table table-bordered mb-0 table-centered">
                            <thead>
                                <tr>
                                    <th>{{ __('site.teams.code') }}</th>
                                    <th>{{ __('site.teams.name') }}</th>
                                    <th class="text-center">{{ __('site.teams.description') }}</th>
                                    <th class="text-center">{{ __('site.teams.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($teams as $team)
                                    <tr>
                                        <td>
                                            <span class="badge badge-classic">{{ $team->code }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img
                                                    src="{{ image_url($team->logo) }}"
                                                    alt="{{ $team->name }}"
                                                    class="rounded-circle thumb-sm mr-1"
                                                >
                                                <span class="font-weight-bold">{{ $team->name }}</span>
                                            </div>
                                        </td>
                                        <td>{{ $team->description }}</td>
                                        <td class="text-center text-nowrap">
                                            <a
                                                href="{{ route('teams.show', $team) }}"
                                                class="btn btn-sm btn-outline-gray mr-1"
                                                title="{{ __('common.button.view') }}"
                                            >
                                                <i class="fas fa-eye" aria-hidden="true"></i>
                                            </a>
                                            @can('teams.delete')
                                                <x-form.confirm-button
                                                    :action="route('teams.restore', $team)"
                                                    title="{{ __('common.messages.restore_confirm') }}"
                                                    text="{{ __('common.messages.restore_sure') }}"
                                                    confirm-text="{{ __('common.button.restore') }}"
                                                    cancel-text="{{ __('common.button.cancel') }}"
                                                    icon="fas fa-undo"
                                                    class="btn btn-sm btn-outline-success"
                                                    label="{{ __('common.button.restore') }}"
                                                />
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            <i class="fas fa-users d-block font-20 mb-2" aria-hidden="true"></i>
                                            {{ __('site.teams.no_teams') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <x-pagination :paginator="$teams" />
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <link href="{{ asset('plugins/sweet-alert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('plugins/animate/animate.css') }}" rel="stylesheet" type="text/css">
@endpush

@push('scripts')
    <script src="{{ asset('plugins/sweet-alert2/sweetalert2.min.js') }}"></script>
@endpush

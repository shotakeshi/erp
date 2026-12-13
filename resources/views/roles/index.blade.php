@use('App\Enums\CoreRole')
@push('title', __('site.roles.title'))
@extends('layouts.master')

@section('content')
    <x-page-title
        title="{{ __('site.roles.title') }}"
        :breadcrumbs="[
            ['title' => __('site.roles.title'), 'url' => route('roles.index')],
            ['title' => __('site.roles.list')],
        ]"
    />

    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="card">
                <div class="card-body">
                    @can('roles.create')
                        <x-action-button
                            icon="fas fa-plus"
                            type="primary"
                            :href="route('roles.create')"
                        >
                            {{ __('site.roles.add') }}
                        </x-action-button>
                    @endcan
                    <div class="table-responsive mt-3">
                        <table class="table mb-0 table-centered table-hover">
                            <thead class="bg-light">
                                <tr>
                                    <td>{{ __('site.roles.name') }}</td>
                                    <td class="text-center">{{ __('site.roles.permissions') }}</td>
                                    <td class="text-center">
                                        <i class="fa fa-users" aria-hidden="true"></i>
                                        <span class="sr-only">{{ __('site.roles.users_count') }}</span>
                                    </td>
                                    <td class="text-center"></td>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($roles as $role)
                                    @php $isCore = CoreRole::isCore($role->name); @endphp
                                    <tr>
                                        <td>
                                            {{ $role->name }}
                                            @if($isCore)
                                                <span class="badge badge-soft-primary ml-1">{{ __('site.roles.core') }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $role->permissions_count }}</td>
                                        <td class="text-center">{{ $role->users_count }}</td>
                                        <td class="text-center">
                                            @can('roles.edit')
                                                <a
                                                    href="{{ route('roles.edit', $role) }}"
                                                    class="btn btn-sm btn-outline-warning"
                                                    title="{{ __('common.button.edit') }}"
                                                >
                                                    <i class="fas fa-edit" aria-hidden="true"></i>
                                                </a>
                                            @endcan
                                            @if(! $isCore)
                                                @can('roles.delete')
                                                    <x-form.delete-button :action="route('roles.destroy', $role)" />
                                                @endcan
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">{{ __('site.roles.empty') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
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
    <script src="{{ asset('pages/jquery.sweet-alert.init.js') }}"></script>
@endpush

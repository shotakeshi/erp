@push('title', __('site.roles.edit'))
@extends('layouts.master')

@section('content')
    <x-page-title
        title="{{ __('site.roles.edit') }}"
        :breadcrumbs="[
            ['title' => __('site.roles.title'), 'url' => route('roles.index')],
            ['title' => __('site.roles.edit')],
        ]"
    />

    <div class="row">
        <div class="col-lg-10 mx-auto">
            @include('roles.partials._form-upsert', [
                'action' => route('roles.update', $role),
                'method' => 'PUT',
            ])
        </div>
    </div>
@endsection

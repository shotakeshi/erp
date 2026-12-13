@push('title', __('site.roles.add'))
@extends('layouts.master')

@section('content')
    <x-page-title
        title="{{ __('site.roles.add') }}"
        :breadcrumbs="[
            ['title' => __('site.roles.title'), 'url' => route('roles.index')],
            ['title' => __('site.roles.add')],
        ]"
    />

    <div class="row">
        <div class="col-lg-10 mx-auto">
            @include('roles.partials._form-upsert', [
                'action' => route('roles.store'),
                'method' => 'POST',
            ])
        </div>
    </div>
@endsection

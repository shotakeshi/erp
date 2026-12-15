@extends('errors.layout')

@section('title', __('common.errors.403.title'))

@section('message', __('common.errors.403.message'))

@section('image')
    <div class="text-center mt-4">
        <i class="fas fa-lock text-primary display-1" aria-hidden="true"></i>
        <p class="display-1 text-primary mb-0">403</p>
    </div>
@endsection

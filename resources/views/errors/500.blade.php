@extends('errors.layout')

@section('title', __('common.errors.500.title'))

@section('message', __('common.errors.500.message'))

@section('image')
    <img
        src="{{ asset('images/500.png') }}"
        class="d-block mx-auto mt-4 img-fluid"
        alt="500"
        width="333"
    >
@endsection

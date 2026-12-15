@extends('errors.layout')

@section('title', __('common.errors.404.title'))

@section('message', __('common.errors.404.message'))

@section('image')
    <img
        src="{{ asset('images/404.png') }}"
        class="d-block mx-auto mt-4 img-fluid"
        alt="404"
        width="333"
    >
@endsection

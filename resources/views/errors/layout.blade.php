<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <title>{{ config('app.name') }} | @yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <link rel="shortcut icon" href="{{ asset('images/favicon.ico') }}">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('css/app.min.css') }}" rel="stylesheet" type="text/css" />
</head>
<body class="account-body accountbg">
    <div class="container">
        <div class="row vh-100">
            <div class="col-12 align-self-center">
                <div class="auth-page">
                    <div class="card auth-card shadow-lg">
                        <div class="card-body">
                            <div class="px-3">
                                <div class="auth-logo-box text-center">
                                    <a href="{{ route('dashboard') }}" class="logo logo-admin">
                                        <img
                                            src="{{ asset('images/logo-sm.png') }}"
                                            class="auth-logo"
                                            alt="{{ config('app.name') }}"
                                            height="55"
                                        >
                                    </a>
                                </div>
                                @yield('image')
                                <div class="text-center auth-logo-text mb-4">
                                    <h4 class="mt-5 mb-3">@yield('title')</h4>
                                    <p class="text-muted mb-4">@yield('message')</p>
                                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-gradient-primary">
                                        <i class="fas fa-home mr-1" aria-hidden="true"></i>
                                        {{ __('common.errors.back_to_dashboard') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

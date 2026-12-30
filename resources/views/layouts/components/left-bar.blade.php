<!-- leftbar-tab-menu -->
<div class="leftbar-tab-menu">
    <div class="main-icon-menu slimscroll-menu">
        <a href="{{ route('dashboard') }}" class="logo logo-metrica d-block text-center">
            <span>
                <img src="{{ asset('images/logo-sm.png') }}" alt="ERP SYSTEM" class="logo-sm">
            </span>
        </a>
        <nav class="nav">
            <a href="#Dashboard" class="nav-link" data-toggle="tooltip-custom" data-placement="right"  data-trigger="hover" title="" data-original-title="Dashboard">
                <i data-feather="home" class="align-self-center menu-icon icon-dual"></i>
            </a><!--end Dashboards-->
        </nav><!--end nav-->
    </div><!--end main-icon-menu-->

    <div class="main-menu-inner">
        <!-- LOGO -->
        <div class="topbar-left">
            <a href="{{ route('dashboard') }}" class="logo">
                <span>
                    <img src="{{ asset('images/logo-lg.png') }}" alt="ERP SYSTEM" class="logo-lg logo-dark">
                    <img src="{{ asset('images/logo-lg.png') }}" alt="ERP SYSTEM" class="logo-lg logo-light">
                </span>
            </a>
        </div>
        <!--end logo-->
        <div class="menu-body slimscroll">
            <div id="Dashboard" class="main-icon-menu-pane active">
                <div class="title-box">
                    <h6 class="menu-title">{{ __('site.people') }}</h6>
                </div>
                <ul class="nav">
                    @can('employees.view')
                    <li class="nav-item"><a class="nav-link" href="{{ route('employees.index') }}">{{ __('site.employees.manage') }}</a></li>
                    @endcan
                    @can('departments.view')
                    <li class="nav-item"><a class="nav-link" href="{{ route('departments.index') }}">{{ __('site.employees.department') }}</a></li>
                    @endcan
                    @can('positions.view')
                        <li class="nav-item"><a class="nav-link" href="{{ route('positions.index') }}">{{ __('site.positions.title') }}</a></li>
                    @endcan
                    @can('teams.view')
                        <li class="nav-item"><a class="nav-link" href="{{ route('teams.index') }}">{{ __('site.teams.title') }}</a></li>
                    @endcan
{{--                    @can('projects.view')--}}
{{--                        <li class="nav-item"><a class="nav-link" href="{{ route('projects.index') }}">{{ __('site.projects.title') }}</a></li>--}}
{{--                    @endcan--}}
                    @can('leave_types.view')
                        <li class="nav-item"><a class="nav-link" href="{{ route('leave-types.index') }}">{{ __('site.leave_types.title') }}</a></li>
                    @endcan
                    @can('leave_policies.view')
                        <li class="nav-item"><a class="nav-link" href="{{ route('leave-policies.index') }}">{{ __('site.leave_policies.title') }}</a></li>
                    @endcan
                    @can('leave_applications.view')
                        <li class="nav-item"><a class="nav-link" href="{{ route('leave-applications.index') }}">{{ __('site.leave_applications.title') }}</a></li>
                    @endcan
                    @can('leave_balances.view')
                        <li class="nav-item"><a class="nav-link" href="{{ route('leave-balances.index') }}">{{ __('site.leave_balances.title') }}</a></li>
                    @endcan
                    @can('roles.view')
                        <li class="nav-item"><a class="nav-link" href="{{ route('roles.index') }}">{{ __('site.roles.title') }}</a></li>
                    @endcan

                </ul>
            </div><!-- end Dashboards -->
        </div><!--end menu-body-->
    </div><!-- end main-menu-inner-->
</div>
<!-- end leftbar-tab-menu-->
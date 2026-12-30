<!-- Top Bar Start -->
<div class="topbar">
    <!-- Navbar -->
    <nav class="navbar-custom">
        <ul class="list-unstyled topbar-nav float-right mb-0">
            @php($currentLanguage = App\Enums\Language::tryFrom(app()->getLocale()))
            <li class="hidden-sm">
                <a class="nav-link dropdown-toggle waves-effect waves-light" data-toggle="dropdown" href="javascript: void(0);" role="button"
                   aria-haspopup="false" aria-expanded="false">
                    @if ($currentLanguage)
                        {{ $currentLanguage->label() }}
                        <img src="{{ asset('images/flags/'.$currentLanguage->value.'.jpg') }}" class="ml-2" height="16" alt=""/>
                    @endif
                    <i class="mdi mdi-chevron-down" aria-hidden="true"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    @foreach(App\Enums\Language::cases() as $language)
                        <a
                            @class(['dropdown-item', 'active' => $language === $currentLanguage])
                            href="{{ route('language.update', $language) }}"
                            lang="{{ $language->value }}"
                        >
                            <span> {{ $language->label() }} </span>
                            <img src="{{ asset('images/flags/'.$language->value.'.jpg') }}" alt="" class="ml-2 float-right" height="14"/>
                        </a>
                    @endforeach
                </div>
            </li>
            <li class="dropdown">
                <a class="nav-link dropdown-toggle waves-effect waves-light nav-user" data-toggle="dropdown" href="#" role="button"
                   aria-haspopup="false" aria-expanded="false">
                    <img src="{{ image_url(Auth::user()->employee?->avatar, 'images/logo-thk.jpg') }}" alt="{{ Auth::user()->email }}" class="rounded-circle thumb-md">
                    <span class="ml-1 nav-user-name hidden-sm">{{ Auth::user()->name }}<i class="mdi mdi-chevron-down"></i> </span>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    @if (Auth::user()->employee)
                        <a class="dropdown-item" href="{{ route('employees.show', Auth::user()->employee) }}"><i class="dripicons-user text-muted mr-2"></i> Profile</a>
                    @endif
                    <a class="dropdown-item" href="{{ route('profiles.change-password') }}"><i class="fas fa-key text-muted mr-2"></i> {{ __('site.profiles.change_password') }}</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="mdi mdi-power text-danger mr-2"></i> {{ __('common.button.logout') }}
                    </a>
                    <form id="logout-form" class="d-none" action="{{ route('logout') }}" method="POST">
                        @csrf
                    </form>
                </div>
            </li>
            <li class="mr-2">
                <a href="#" class="nav-link" data-toggle="modal" data-animation="fade" data-target=".modal-rightbar">
                    <i data-feather="align-right" class="align-self-center"></i>
                </a>
            </li>
        </ul><!--end topbar-nav-->

        <ul class="list-unstyled topbar-nav mb-0">
            <li>
                <a href="{{ route('dashboard') }}">
                    <span class="responsive-logo">
                        <img src="{{ asset('images/logo-sm.png') }}" alt="logo-small" class="logo-sm align-self-center" height="34">
                    </span>
                </a>
            </li>
            <li>
                <button class="button-menu-mobile nav-link waves-effect waves-light">
                    <i data-feather="menu" class="align-self-center"></i>
                </button>
            </li>
        </ul>
    </nav>
    <!-- end navbar-->
</div>
<!-- Top Bar End -->
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PatitasPerdidas') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="app-body">
    <a class="skip-link" href="#main-content">Saltar al contenido principal</a>
    <div id="app">
        @hasSection('navbar')
            @yield('navbar')
        @else
            <nav class="navbar navbar-expand-md site-navbar">
                <div class="container">
                    <a class="navbar-brand site-navbar__brand" href="{{ url('/') }}">
                        <img class="brand-logo" src="{{ asset('images/brand/patitas-logo.jpg') }}" alt="Logotipo PatitasPerdidas">
                        <span class="brand-text">{{ config('app.name', 'PatitasPerdidas') }}</span>
                    </a>
                    <button class="navbar-toggler site-navbar__toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav me-auto"></ul>

                        <ul class="navbar-nav ms-auto">
                            @guest
                                @if (Route::has('login'))
                                    <li class="nav-item">
                                        <a class="nav-link site-navbar__link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                    </li>
                                @endif

                                @if (Route::has('register'))
                                    <li class="nav-item">
                                        <a class="nav-link site-navbar__link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                    </li>
                                @endif
                            @else
                                <li class="nav-item dropdown">
                                    <a id="navbarDropdown" class="nav-link dropdown-toggle site-navbar__link" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                        {{ Auth::user()->name }}
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                        <a class="dropdown-item" href="{{ route('logout') }}"
                                           onclick="event.preventDefault();
                                                         document.getElementById('logout-form').submit();">
                                            {{ __('Logout') }}
                                        </a>

                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                            @csrf
                                        </form>
                                    </div>
                                </li>
                            @endguest
                        </ul>
                    </div>
                </div>
            </nav>
        @endif

        <main id="main-content" class="@yield('main-class', 'py-4')" tabindex="-1">
            @yield('content')
        </main>

        @hasSection('page-footer')
            @yield('page-footer')
        @else
            <footer class="home-footer">
                <div class="container home-footer__content">
                    <div>
                        <p class="home-footer__brand">{{ config('app.name', 'PatitasPerdidas') }}</p>
                        <p class="home-footer__copy">Operamos 24/7 para apoyar rescates en toda la región.</p>
                    </div>
                    <div class="home-footer__meta">
                        <span>&copy; {{ now()->year }} PatitasPerdidas</span>
                        <span>Equipo de respuesta inmediata</span>
                    </div>
                </div>
            </footer>
        @endif
    </div>
    @stack('scripts')
</body>
</html>

{{--
    Layout principal de la aplicación
    Estructura base HTML que usan todas las vistas
    Incluye: head, navbar, main content, footer
--}}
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
        {{-- Incluir el componente navbar reutilizable --}}
        @include('partials.navbar')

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

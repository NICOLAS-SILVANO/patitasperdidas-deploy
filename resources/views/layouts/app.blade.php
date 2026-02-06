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
            <footer class="site-footer">
                <div class="container">
                    <div class="site-footer__main">
                        <div class="site-footer__grid">
                            {{-- Columna: Acerca de --}}
                            <div class="site-footer__column">
                                <h3 class="site-footer__heading">Acerca de</h3>
                                <ul class="site-footer__list">
                                    <li class="site-footer__list-item">
                                        <a href="#" class="site-footer__link">Sobre nosotros</a>
                                    </li>
                                    <li class="site-footer__list-item">
                                        <a href="#" class="site-footer__link">Nuestra misión</a>
                                    </li>
                                    <li class="site-footer__list-item">
                                        <a href="#" class="site-footer__link">Cómo funciona</a>
                                    </li>
                                    <li class="site-footer__list-item">
                                        <a href="#" class="site-footer__link">Historias de éxito</a>
                                    </li>
                                </ul>
                            </div>

                            {{-- Columna: Servicios --}}
                            <div class="site-footer__column">
                                <h3 class="site-footer__heading">Servicios</h3>
                                <ul class="site-footer__list">
                                    <li class="site-footer__list-item">
                                        <a href="#" class="site-footer__link">Reportar mascota perdida</a>
                                    </li>
                                    <li class="site-footer__list-item">
                                        <a href="#" class="site-footer__link">Buscar mascotas</a>
                                    </li>
                                    <li class="site-footer__list-item">
                                        <a href="#" class="site-footer__link">Reportar avistamiento</a>
                                    </li>
                                    <li class="site-footer__list-item">
                                        <a href="#" class="site-footer__link">Unirse como voluntario</a>
                                    </li>
                                </ul>
                            </div>

                            {{-- Columna: Recursos --}}
                            <div class="site-footer__column">
                                <h3 class="site-footer__heading">Recursos</h3>
                                <ul class="site-footer__list">
                                    <li class="site-footer__list-item">
                                        <a href="#" class="site-footer__link">Guía de prevención</a>
                                    </li>
                                    <li class="site-footer__list-item">
                                        <a href="#" class="site-footer__link">Consejos de búsqueda</a>
                                    </li>
                                    <li class="site-footer__list-item">
                                        <a href="#" class="site-footer__link">Preguntas frecuentes</a>
                                    </li>
                                    <li class="site-footer__list-item">
                                        <a href="#" class="site-footer__link">Blog</a>
                                    </li>
                                </ul>
                            </div>

                            {{-- Columna: Legal --}}
                            <div class="site-footer__column">
                                <h3 class="site-footer__heading">Legal</h3>
                                <ul class="site-footer__list">
                                    <li class="site-footer__list-item">
                                        <a href="#" class="site-footer__link">Términos y condiciones</a>
                                    </li>
                                    <li class="site-footer__list-item">
                                        <a href="#" class="site-footer__link">Política de privacidad</a>
                                    </li>
                                    <li class="site-footer__list-item">
                                        <a href="#" class="site-footer__link">Política de cookies</a>
                                    </li>
                                    <li class="site-footer__list-item">
                                        <a href="#" class="site-footer__link">Aviso legal</a>
                                    </li>
                                </ul>
                            </div>

                            {{-- Columna: Contacto --}}
                            <div class="site-footer__column">
                                <h3 class="site-footer__heading">Contacto</h3>
                                <div style="display: flex; flex-direction: column; gap: 1rem;">
                                    <div class="site-footer__contact-item">
                                        <span class="site-footer__contact-icon">📧</span>
                                        <a href="mailto:contacto@patitasperdidas.com" class="site-footer__contact-link">
                                            contacto@patitasperdidas.com
                                        </a>
                                    </div>
                                    <div class="site-footer__contact-item">
                                        <span class="site-footer__contact-icon">📞</span>
                                        <a href="tel:+525512345678" class="site-footer__contact-link">
                                            +52 55 1234 5678
                                        </a>
                                    </div>
                                    <div class="site-footer__contact-item">
                                        <span class="site-footer__contact-icon">⏰</span>
                                        <span>Atención 24/7</span>
                                    </div>
                                    
                                    <div class="site-footer__social">
                                        <a href="#" class="site-footer__social-link" aria-label="Facebook" title="Facebook">
                                            <span>f</span>
                                        </a>
                                        <a href="#" class="site-footer__social-link" aria-label="Twitter" title="Twitter">
                                            <span>𝕏</span>
                                        </a>
                                        <a href="#" class="site-footer__social-link" aria-label="Instagram" title="Instagram">
                                            <span>📷</span>
                                        </a>
                                        <a href="#" class="site-footer__social-link" aria-label="WhatsApp" title="WhatsApp">
                                            <span>💬</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Sección inferior con copyright --}}
                    <div class="site-footer__bottom">
                        <div class="site-footer__bottom-content">
                            <p class="site-footer__copyright">
                                &copy; {{ now()->year }} {{ config('app.name', 'PatitasPerdidas') }}. Todos los derechos reservados.
                            </p>
                            <div class="site-footer__credits">
                                <span class="site-footer__copyright">Operamos 24/7 para apoyar rescates en toda la región</span>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        @endif
    </div>
    @stack('scripts')
</body>
</html>

{{--
=================================================================
NAVBAR REUTILIZABLE - CORREGIDO
=================================================================
Este componente se utiliza en todas las vistas de la aplicación
Implementa navegación responsive con Bootstrap y estados activos
--}}

@php
    // Definición de items del menú de navegación
    // NOTA: Cambiar los '#' por route('nombre.ruta') cuando la s rutas estén definidas en routes/web.php
    $navItems = [
        [
            'label' => 'Mascotas',
            'url' => '#',
            'routes' => ['mascotas', 'mascotas/*', 'mascotas/mapa-reportes'],
            'items' => [
                ['label' => 'Tus Mascotas', 'url' => route('mascotas.index')],
                ['label' => 'Mis avistamientos', 'url' => '#'],
                ['label' => 'Adopciones', 'url' => route('adopciones.index')],
            ],
        ],
        [
            'label' => 'Comunidad',
            'url' => '#',
            'routes' => ['comunidad', 'comunidad/*', 'comentarios', 'comentarios/*'],
            'items' => [
                ['label' => 'Foro', 'url' => route('comentarios.index'), 'icon' => 'bi-chat-dots'],
                ['label' => 'Mapa perdidas', 'url' => route('mascotas.mapa-reportes'), 'icon' => 'bi-map-marker-alt'],
                ['label' => 'Voluntarios', 'url' => '#', 'icon' => 'bi-people'],
                ['label' => 'Historias felices', 'url' => '#', 'icon' => 'bi-emoji-smile'],
            ],
        ],
        [
            'label' => 'Servicios',
            'url' => '#',
            'routes' => ['servicios', 'servicios/*', 'mi-negocio', 'mi-negocio/*', 'unirse-como-socio', 'unirse-como-socio/*'],
            'items' => [
                Auth::check() && Auth::user()->rol === 'comercial'
                    ? ['label' => 'Mi Negocio', 'url' => route('comercial.dashboard'), 'icon' => 'bi-shop']
                    : ['label' => 'Actualizar a Perfil Comercial', 'url' => Auth::check() ? route('comercial.index') : route('login'), 'icon' => 'bi-shop-window'],
                ['label' => 'Consultas veterinarias', 'url' => '#', 'icon' => 'bi-heart-pulse'],
                ['label' => 'Alianzas', 'url' => '#', 'icon' => 'bi-people'],
                ['label' => 'Donaciones', 'url' => '#', 'icon' => 'bi-gift'],
            ],
        ],
        [
            'label' => 'Contacto',
            'url' => '#',
            'routes' => ['contacto', 'soporte', 'ayuda'],
            'items' => [
                ['label' => 'Soporte', 'url' => '#', 'icon' => 'bi-headset'],
                ['label' => 'Prensa', 'url' => '#', 'icon' => 'bi-megaphone'],
                ['label' => 'Preguntas frecuentes', 'url' => '#', 'icon' => 'bi-question-circle'],
            ],
        ],
    ];

    // Función helper para determinar si una ruta está activa
    $isActive = function($routes) {
        if (!$routes) return false;
        $routes = is_array($routes) ? $routes : [$routes];

        // Obtener la ruta actual (sin parámetros)
        $currentRoute = request()->route()->getName();

        // Verificar si la ruta actual coincide con alguna de las rutas del patrón
        foreach ($routes as $route) {
            // Si es un patrón con wildcard (ej: mascotas/*)
            if (str_ends_with($route, '/*')) {
                $baseRoute = substr($route, 0, -2);
                if (str_starts_with($currentRoute, $baseRoute)) {
                    return true;
                }
            }
            // Si es una ruta exacta
            elseif ($currentRoute === $route) {
                return true;
            }
            // Verificar por URL (para rutas sin nombre)
            elseif (request()->is($route)) {
                return true;
            }
        }
        return false;
    };
@endphp

{{-- Barra de navegación principal --}}
<nav class="navbar navbar-expand-lg site-navbar" role="navigation" aria-label="Navegación principal">
    <div class="container">

        {{-- Logo y nombre de la marca --}}
        <a class="navbar-brand site-navbar__brand" href="{{ url('/') }}" aria-label="Ir a inicio">
            <img
                class="brand-logo"
                src="{{ asset('images/brand/patitas-logo.jpg') }}"
                alt="Logotipo PatitasPerdidas"
                width="40"
                height="40"
            >
            <span class="brand-text">{{ config('app.name', 'PatitasPerdidas') }}</span>
        </a>

        {{-- Botón hamburguesa para móviles --}}
        <button
            class="navbar-toggler site-navbar__toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMainContent"
            aria-controls="navbarMainContent"
            aria-expanded="false"
            aria-label="Abrir menú de navegación"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Contenido colapsable del navbar --}}
        <div class="collapse navbar-collapse" id="navbarMainContent">

            {{-- Wrapper para menú y autenticación alineados a la derecha --}}
            <div class="d-flex ms-auto align-items-center" style="gap: 0.5rem;">
                {{-- Menú principal de navegación --}}
                <ul class="navbar-nav site-navbar__menu">
                @foreach ($navItems as $navItem)
                    <li class="nav-item dropdown site-navbar__item">
                        {{-- Botón principal del menú con dropdown --}}
                        <a
                            class="nav-link dropdown-toggle site-navbar__link {{ $isActive($navItem['routes'] ?? []) ? 'active' : '' }}"
                            href="{{ $navItem['url'] }}"
                            id="dropdown{{ $loop->index }}"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            aria-haspopup="true"
                        >
                            {{ $navItem['label'] }}
                        </a>

                        {{-- Menú desplegable con subitems --}}
                        <ul class="dropdown-menu site-navbar__dropdown" aria-labelledby="dropdown{{ $loop->index }}">
                            @foreach ($navItem['items'] as $subItem)
                                <li>
                                    <a
                                        class="dropdown-item site-navbar__dropdown-item {{ request()->routeIs($subItem['url']) ? 'active' : '' }} {{ ($subItem['highlight'] ?? false) ? 'fw-semibold text-danger' : '' }}"
                                        href="{{ $subItem['url'] }}"
                                    >
                                        <span class="d-inline-flex align-items-center gap-2">
                                            @if(!empty($subItem['icon']))
                                                <i class="bi {{ $subItem['icon'] }}" aria-hidden="true"></i>
                                            @endif
                                            <span>{{ $subItem['label'] }}</span>
                                            @if($subItem['highlight'] ?? false)
                                                <span class="badge bg-danger rounded-pill ms-2">Nuevo</span>
                                            @endif
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @endforeach
            </ul>

            {{-- Sección de autenticación (derecha) --}}
            <ul class="navbar-nav ms-auto site-navbar__auth">
                @guest
                    {{-- Botones para usuarios no autenticados --}}
                    <li class="nav-item">
                        <a
                            class="btn site-navbar__btn {{ request()->routeIs('login') ? 'active' : '' }}"
                            href="{{ route('login') }}"
                            role="button"
                        >
                            Iniciar sesión
                        </a>
                    </li>
                    <li class="nav-item">
                        <a
                            class="btn site-navbar__btn {{ request()->routeIs('register') ? 'active' : '' }}"
                            href="{{ route('register') }}"
                            role="button"
                        >
                            Crear cuenta
                        </a>
                    </li>
                @else
                    {{-- Dropdown de perfil para usuarios autenticados --}}
                    <li class="nav-item dropdown site-navbar__profile">
                        <a
                            class="nav-link dropdown-toggle site-navbar__profile-toggle"
                            href="#"
                            id="navbarProfileDropdown"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            aria-label="Menú de perfil"
                        >
                            {{-- Avatar pequeño --}}
                            <span class="site-navbar__profile-icon">
                                @if(Auth::user()->foto_perfil)
                                    <img src="{{ asset('storage/' . Auth::user()->foto_perfil) }}"
                                         alt="Foto de perfil"
                                         class="rounded-circle"
                                         style="width: 32px; height: 32px; object-fit: cover;">
                                @elseif(Auth::user()->avatar_url)
                                    <img src="{{ Auth::user()->avatar_url }}"
                                         alt="Avatar"
                                         class="rounded-circle"
                                         style="width: 32px; height: 32px; object-fit: cover;">
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                        <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/>
                                    </svg>
                                @endif
                            </span>
                            {{-- Nombre del usuario --}}
                            <span class="site-navbar__profile-name">
                                {{ Auth::user()->nombres ?? Auth::user()->name }}
                            </span>
                        </a>

                        {{-- Menú desplegable de perfil --}}
                        <ul class="dropdown-menu dropdown-menu-end site-navbar__profile-menu" aria-labelledby="navbarProfileDropdown">
                            {{-- Ver perfil --}}
                            <li>
                                <a class="dropdown-item site-navbar__profile-item" href="{{ route('perfil.ver') }}">
                                    <i class="bi bi-person-circle me-2"></i>
                                    Ver mi perfil
                                </a>
                            </li>

                            {{-- Editar perfil --}}
                            <li>
                                <a class="dropdown-item site-navbar__profile-item" href="{{ route('perfil.editar') }}">
                                    <i class="bi bi-pencil-square me-2"></i>
                                    Editar perfil
                                </a>
                            </li>

                            {{-- Mis mascotas --}}
                            <li>
                                <a class="dropdown-item site-navbar__profile-item" href="{{ route('mascotas.index') }}">
                                    <i class="bi bi-paw me-2"></i>
                                    Mis mascotas
                                </a>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            {{-- Reportar mascota perdida (si tiene mascotas) --}}
                            @if(Auth::user()->mascotas->count() > 0)
                                <li>
                                    <a class="dropdown-item site-navbar__profile-item text-danger" href="{{ route('mascotas.mapa-reportes') }}">
                                        <i class="bi bi-map-marker-alt me-2"></i>
                                        Ver mapa de perdidas
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </li>

                    {{-- Botón de Cerrar Sesión --}}
                    <li class="nav-item">
                        <button
                            type="button"
                            class="btn site-navbar__btn"
                            data-bs-toggle="modal"
                            data-bs-target="#logoutModal"
                        >
                            <i class="bi bi-box-arrow-right"></i>
                            Salir
                        </button>
                    </li>
                @endguest
            </ul>
            </div>{{-- Fin wrapper derecha --}}
        </div>
    </div>
</nav>

{{-- Modal de confirmación para cerrar sesión --}}
@auth
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel">
                    <i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="text-warning" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                        <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
                    </svg>
                </div>
                <h6 class="text-center mb-3">¿Estás seguro de que deseas cerrar sesión?</h6>
                <p class="text-muted text-center mb-0">Deberás ingresar tus credenciales nuevamente para acceder a tu cuenta.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancelar</button>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-box-arrow-right me-2"></i>Sí, Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const logoutModal = document.getElementById('logoutModal');
        const logoutButton = document.querySelector('[data-bs-target="#logoutModal"]');

        if (logoutModal && logoutButton) {
            logoutModal.addEventListener('hidden.bs.modal', function () {
                logoutButton.blur();
                logoutButton.classList.remove('active', 'show', 'focus');
            });
        }
    });
</script>
@endauth
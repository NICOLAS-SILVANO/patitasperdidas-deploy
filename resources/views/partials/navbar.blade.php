{{-- 
=================================================================
NAVBAR REUTILIZABLE
=================================================================
Este componente se utiliza en todas las vistas de la aplicación
Implementa navegación responsive con Bootstrap y estados activos
--}}

@php
    // Definición de items del menú de navegación
    // NOTA: Cambiar los '#' por route('nombre.ruta') cuando las rutas estén definidas en routes/web.php
    $navItems = [
        [
            'label' => 'Explorar',
            'url' => '#', // Ruta principal del menú
            'routes' => ['explorar', 'explorar/*'], // Rutas para detectar estado activo
            'items' => [
                ['label' => 'Mapa de casos', 'url' => '#'],
                ['label' => 'Alertas activas', 'url' => '#'],
                ['label' => 'Centros de apoyo', 'url' => '#'],
            ],
        ],
        [
            'label' => 'Comunidad',
            'url' => '#',
            'routes' => ['comunidad', 'comunidad/*'],
            'items' => [
                ['label' => 'Voluntarios', 'url' => '#'],
                ['label' => 'Historias recientes', 'url' => '#'],
                ['label' => 'Eventos locales', 'url' => '#'],
            ],
        ],
        [
            'label' => 'Servicios',
            'url' => '#',
            'routes' => ['servicios', 'servicios/*'],
            'items' => [
                ['label' => 'Consultas veterinarias', 'url' => '#'],
                ['label' => 'Alianzas', 'url' => '#'],
                ['label' => 'Donaciones', 'url' => '#'],
            ],
        ],
        [
            'label' => 'Contacto',
            'url' => '#',
            'routes' => ['contacto', 'soporte', 'ayuda'],
            'items' => [
                ['label' => 'Soporte', 'url' => '#'],
                ['label' => 'Prensa', 'url' => '#'],
                ['label' => 'Preguntas frecuentes', 'url' => '#'],
            ],
        ],
    ];

    // Función helper para determinar si una ruta está activa
    $isActive = function($routes) {
        if (!$routes) return false;
        $routes = is_array($routes) ? $routes : [$routes];
        foreach ($routes as $route) {
            if (request()->is($route)) {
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
                            class="nav-link dropdown-toggle site-navbar__link" 
                            href="{{ $navItem['url'] }}" 
                            id="dropdown{{ $loop->index }}" 
                            role="button" 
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
                                        class="dropdown-item site-navbar__dropdown-item {{ $isActive($subItem['url']) ? 'active' : '' }}" 
                                        href="{{ $subItem['url'] }}"
                                    >
                                        {{ $subItem['label'] }}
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
                            class="btn site-navbar__btn {{ request()->is('login') || request()->is('iniciar-sesion') ? 'active' : '' }}" 
                            href="{{ route('login') }}"
                            role="button"
                        >
                            Iniciar sesión
                        </a>
                    </li>
                    <li class="nav-item">
                        <a 
                            class="btn site-navbar__btn {{ request()->is('register') || request()->is('crear-cuenta') || request()->is('registro') ? 'active' : '' }}" 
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
                            {{-- Icono de perfil --}}
                            <span class="site-navbar__profile-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                    <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/>
                                </svg>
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
                                <a class="dropdown-item site-navbar__profile-item" href="#">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                        <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                                        <path d="M8.256 14a4.474 4.474 0 0 1-.229-1.004H3c.001-.246.154-.986.832-1.664C4.484 10.68 5.711 10 8 10c.26 0 .507.009.74.025.226-.341.496-.65.804-.918C9.077 9.038 8.564 9 8 9c-5 0-6 3-6 4s1 1 1 1h5.256z"/>
                                        <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7zm.5-5v1h1a.5.5 0 0 1 0 1h-1v1a.5.5 0 0 1-1 0v-1h-1a.5.5 0 0 1 0-1h1v-1a.5.5 0 0 1 1 0z"/>
                                    </svg>
                                    Ver mi perfil
                                </a>
                            </li>
                            
                            {{-- Editar perfil --}}
                            <li>
                                <a class="dropdown-item site-navbar__profile-item" href="#">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                        <path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207l6.5-6.5zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.499.499 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11l.178-.178z"/>
                                    </svg>
                                    Editar perfil
                                </a>
                            </li>

                            {{-- Divisor --}}
                            <li><hr class="dropdown-divider"></li>

                            {{-- Eliminar cuenta --}}
                            <li>
                                <a 
                                    class="dropdown-item site-navbar__profile-item site-navbar__profile-item--danger" 
                                    href="#"
                                    onclick="return confirm('¿Estás seguro de que deseas eliminar tu cuenta? Esta acción no se puede deshacer.');"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                        <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
                                        <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/>
                                    </svg>
                                    Eliminar cuenta
                                </a>
                            </li>

                            {{-- Divisor --}}
                            <li><hr class="dropdown-divider"></li>

                            {{-- Cerrar sesión --}}
                            <li>
                                <a 
                                    class="dropdown-item site-navbar__profile-item" 
                                    href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0v2z"/>
                                        <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z"/>
                                    </svg>
                                    Cerrar sesión
                                </a>
                            </li>
                        </ul>

                        {{-- Formulario oculto para logout --}}
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                @endguest
            </ul>
            </div>{{-- Fin wrapper derecha --}}
        </div>
    </div>
</nav>

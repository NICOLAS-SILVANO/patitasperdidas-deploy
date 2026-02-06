{{--
    Vista de Visualización de Perfil
    Muestra la información del usuario en modo lectura con opción de editar
--}}
@extends('layouts.app')

@section('content')
<div class="profile-shell">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="profile-card">
                    <header class="profile-card__header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h1 class="profile-card__title">Mi Perfil</h1>
                                <p class="text-muted mb-0">Información de tu cuenta</p>
                            </div>
                            <a href="{{ route('perfil.editar') }}" class="profile-btn profile-btn--primary">
                                Editar Perfil
                            </a>
                        </div>
                    </header>

                    {{-- Avatar y Nombre --}}
                    <div class="profile-avatar-section">
                        <div class="profile-avatar">
                            @if($usuario->avatar_url)
                                <img src="{{ $usuario->avatar_url }}" alt="Avatar de {{ $usuario->nombres }}">
                            @elseif($usuario->foto_perfil)
                                <img src="{{ asset('storage/' . $usuario->foto_perfil) }}" alt="Foto de {{ $usuario->nombres }}">
                            @else
                                <div class="profile-avatar-placeholder">
                                    {{ strtoupper(substr($usuario->nombres, 0, 1)) }}{{ $usuario->apellidos ? strtoupper(substr($usuario->apellidos, 0, 1)) : '' }}
                                </div>
                            @endif
                        </div>
                        <div class="profile-user-name">
                            <h2>{{ $usuario->nombres }} {{ $usuario->apellidos }}</h2>
                            @if($usuario->correo_verificado_en)
                                <span class="profile-verified-badge">✓ Verificado</span>
                            @endif
                        </div>
                    </div>

                    {{-- Información Personal --}}
                    <div class="profile-section">
                        <h3 class="profile-section__title">Información Personal</h3>

                        <div class="profile-info-grid">
                            <div class="profile-info-item">
                                <span class="profile-info-label">Nombre completo:</span>
                                <span class="profile-info-value">{{ $usuario->nombres }} {{ $usuario->apellidos ?? 'No especificado' }}</span>
                            </div>

                            <div class="profile-info-item">
                                <span class="profile-info-label">Correo electrónico:</span>
                                <span class="profile-info-value">{{ $usuario->correo_electronico }}</span>
                            </div>

                            <div class="profile-info-item">
                                <span class="profile-info-label">Teléfono:</span>
                                <span class="profile-info-value">{{ $usuario->telefono ?? 'No especificado' }}</span>
                            </div>

                            <div class="profile-info-item">
                                <span class="profile-info-label">Fecha de registro:</span>
                                <span class="profile-info-value">{{ $usuario->fecha_registro->format('d \d\e F \d\e Y') }}</span>
                            </div>

                            @if($usuario->id_google)
                                <div class="profile-info-item">
                                    <span class="profile-info-label">Cuenta Google:</span>
                                    <span class="profile-info-value">
                                        <img src="{{ asset('images/auth/google-logo.svg') }}" alt="Google" class="profile-provider-icon">
                                        Conectada
                                    </span>
                                </div>
                            @endif

                            @if($usuario->id_facebook)
                                <div class="profile-info-item">
                                    <span class="profile-info-label">Cuenta Facebook:</span>
                                    <span class="profile-info-value">
                                        <img src="{{ asset('images/auth/facebook-logo.svg') }}" alt="Facebook" class="profile-provider-icon">
                                        Conectada
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Estadísticas/Actividad (placeholder para futuro) --}}
                    <div class="profile-section">
                        <h3 class="profile-section__title">Actividad en la Plataforma</h3>
                        <p class="text-muted">Próximamente: estadísticas de tus reportes, alertas y contribuciones a la comunidad.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


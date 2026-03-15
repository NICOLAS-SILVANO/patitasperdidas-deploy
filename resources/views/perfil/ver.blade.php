{{--
    Vista de Perfil de Usuario
    Sigue el diseño de las páginas de autenticación con paleta tierra/café
--}}
@extends('layouts.app')

@section('title', 'Mi Perfil')

@section('content')
<div class="perfil-shell">
    <div class="container">
        @if(session('success'))
            <div class="perfil-alert perfil-alert--success d-flex align-items-start gap-2" id="alert-success" role="status" aria-live="polite">
                <i class="bi bi-check-circle-fill text-success" aria-hidden="true"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="perfil-alert perfil-alert--danger d-flex align-items-start gap-2" id="alert-error" role="alert">
                <i class="bi bi-exclamation-octagon-fill text-danger" aria-hidden="true"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        {{-- Card principal con todos los datos --}}
        <div class="perfil-card">
            <div class="perfil-card__header">
                <h1 class="perfil-card__title d-flex align-items-center gap-2">
                    <i class="bi bi-person-badge-fill text-primary" aria-hidden="true"></i>
                    <span>Mi Perfil</span>
                </h1>
            </div>

            {{-- Avatar y nombre --}}
            <div class="perfil-avatar-section">
                <div class="perfil-avatar">
                    @if(auth()->user()->foto_perfil)
                        <img src="{{ Storage::url(auth()->user()->foto_perfil) }}" alt="{{ auth()->user()->nombres }}">
                    @elseif(auth()->user()->avatar_url)
                        <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->nombres }}">
                    @else
                        <div class="perfil-avatar-placeholder">
                            {{ strtoupper(substr(auth()->user()->nombres, 0, 1)) }}
                        </div>
                    @endif
                    
                    @if(auth()->user()->correo_verificado)
                        <div class="perfil-badge-verificado" title="Correo verificado">
                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                            <span class="visually-hidden">Correo verificado</span>
                        </div>
                    @endif
                </div>
                
                <div class="perfil-user-info">
                    <h2>{{ auth()->user()->nombres }} {{ auth()->user()->apellidos }}</h2>

                    @if(auth()->user()->id_google || auth()->user()->id_facebook)
                        <div class="perfil-user-oauth">
                            @if(auth()->user()->id_google)
                                <span class="perfil-oauth-badge perfil-oauth-badge--standalone">
                                    <img src="https://www.google.com/favicon.ico" alt="Google">
                                    Google
                                </span>
                            @endif
                            @if(auth()->user()->id_facebook)
                                <span class="perfil-oauth-badge perfil-oauth-badge--standalone">
                                    <img src="https://www.facebook.com/favicon.ico" alt="Facebook">
                                    Facebook
                                </span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <div class="perfil-form-panel">
                <header class="perfil-form-panel__header">
                    <h3 class="perfil-form-panel__title d-flex align-items-center gap-2">
                        <i class="bi bi-person-lines-fill text-primary" aria-hidden="true"></i>
                        <span>Tu información</span>
                    </h3>
                    <p class="perfil-form-panel__subtitle">Solo tú puedes ver esta información personal.</p>
                </header>

                <div class="perfil-form-fields">
                    <div class="perfil-form-field">
                        <span class="perfil-form-label">Correo electrónico</span>
                        <span class="perfil-form-value">{{ auth()->user()->correo_electronico }}</span>
                    </div>

                    <div class="perfil-form-field">
                        <span class="perfil-form-label">Teléfono</span>
                        <span class="perfil-form-value">
                            @if(auth()->user()->telefono)
                                {{ auth()->user()->telefono }}
                            @else
                                <span class="perfil-data-empty">No especificado</span>
                            @endif
                        </span>
                    </div>

                    <div class="perfil-form-field">
                        <span class="perfil-form-label">Miembro desde</span>
                        <span class="perfil-form-value">
                            {{ auth()->user()->created_at->locale('es')->translatedFormat('d \d\e F \d\e Y') }}
                        </span>
                    </div>

                    @if(auth()->user()->biografia)
                        <div class="perfil-form-field perfil-form-field--full">
                            <span class="perfil-form-label">Biografía</span>
                            <span class="perfil-form-value perfil-form-value--paragraph">{{ auth()->user()->biografia }}</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Botones de acción --}}
            <div class="perfil-actions">
                <a href="{{ route('perfil.editar') }}" class="perfil-btn d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                    <span>Editar Perfil</span>
                </a>
            </div>
        </div>

        {{-- Zona de Peligro --}}
        <div class="perfil-danger-zone">
            <div class="perfil-danger-zone__header d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill text-danger" aria-hidden="true"></i>
                <h3 class="mb-0">Zona de Peligro</h3>
            </div>
            
            <div class="perfil-danger-grid">
                {{-- Suspender cuenta --}}
                <div class="perfil-danger-item">
                    <h4 class="d-flex align-items-center gap-2">
                        <i class="bi bi-pause-circle-fill text-warning" aria-hidden="true"></i>
                        <span>Suspender Cuenta</span>
                    </h4>
                    <p>Suspende temporalmente tu cuenta. Podrás reactivarla más tarde.</p>
                    <button type="button" class="perfil-btn perfil-btn--warning d-flex align-items-center justify-content-center gap-2" data-bs-toggle="modal" data-bs-target="#modalSuspender">
                        <i class="bi bi-pause-fill" aria-hidden="true"></i>
                        <span>Suspender Cuenta</span>
                    </button>
                </div>

                {{-- Eliminar cuenta --}}
                <div class="perfil-danger-item">
                    <h4 class="d-flex align-items-center gap-2">
                        <i class="bi bi-trash-fill text-danger" aria-hidden="true"></i>
                        <span>Eliminar Cuenta</span>
                    </h4>
                    <p>Elimina permanentemente tu cuenta y todos tus datos. Esta acción no se puede deshacer.</p>
                    <button type="button" class="perfil-btn perfil-btn--danger d-flex align-items-center justify-content-center gap-2" data-bs-toggle="modal" data-bs-target="#modalEliminar">
                        <i class="bi bi-trash3-fill" aria-hidden="true"></i>
                        <span>Eliminar Cuenta</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Suspender Cuenta --}}
<div class="modal fade" id="modalSuspender" tabindex="-1" aria-labelledby="modalSuspenderLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('perfil.suspender') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title d-flex align-items-center gap-2" id="modalSuspenderLabel">
                        <i class="bi bi-pause-circle" aria-hidden="true"></i>
                        <span>Suspender Cuenta</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>¿Estás seguro de que deseas suspender tu cuenta temporalmente?</p>
                    <div class="mb-3">
                        <label for="razon_suspension" class="form-label">Razón (opcional)</label>
                        <textarea 
                            class="form-control" 
                            id="razon_suspension" 
                            name="razon" 
                            rows="3"
                            placeholder="¿Por qué deseas suspender tu cuenta?"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="perfil-btn perfil-btn--warning">Suspender</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Eliminar Cuenta --}}
<div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="modalEliminarLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('perfil.eliminar') }}">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title d-flex align-items-center gap-2" id="modalEliminarLabel">
                        <i class="bi bi-exclamation-octagon-fill text-danger" aria-hidden="true"></i>
                        <span>Eliminar Cuenta Permanentemente</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="perfil-alert perfil-alert--danger mb-3 d-flex align-items-start gap-2">
                        <i class="bi bi-shield-exclamation text-danger" aria-hidden="true"></i>
                        <div>
                            <strong>¡Atención!</strong> Esta acción eliminará permanentemente tu cuenta y todos tus datos.
                        </div>
                    </div>

                    {{-- Campo de contraseña: solo para usuarios con cuenta local --}}
                    @if(Auth::user()->proveedor === \App\Enums\AuthProvider::Local)
                    <div class="mb-3">
                        <label for="contraseña_confirmacion" class="form-label">
                            Confirma tu contraseña
                            <span class="text-danger" aria-hidden="true">*</span>
                            <span class="visually-hidden">Campo obligatorio</span>
                        </label>
                        <input 
                            type="password" 
                            class="form-control @error('password') is-invalid @enderror" 
                            id="contraseña_confirmacion" 
                            name="password"
                            required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    @else
                    {{-- Usuarios OAuth: informar que no necesitan contraseña --}}
                    <!-- <div class="perfil-alert perfil-alert--info mb-3 d-flex align-items-start gap-2">
                        <i class="bi bi-info-circle-fill text-primary" aria-hidden="true"></i> -->
                        <!-- <div>
                            Tu cuenta está vinculada con <strong>{{ ucfirst(Auth::user()->proveedor->value) }}</strong>.
                            No se requiere contraseña para continuar.
                        </div> -->
                    <!-- </div> -->
                    @endif

                    <div class="mb-3">
                        <label for="confirmacion_texto" class="form-label">
                            Escribe <strong>ELIMINAR</strong> para confirmar
                            <span class="text-danger" aria-hidden="true">*</span>
                            <span class="visually-hidden">Campo obligatorio</span>
                        </label>
                        <input 
                            type="text" 
                            class="form-control @error('confirmacion') is-invalid @enderror" 
                            id="confirmacion_texto" 
                            name="confirmacion"
                            required
                            placeholder="ELIMINAR">
                        @error('confirmacion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="perfil-btn perfil-btn--danger d-flex align-items-center gap-2">
                        <i class="bi bi-trash-fill" aria-hidden="true"></i>
                        <span>Eliminar Definitivamente</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Script para auto-ocultar alertas después de 5 segundos --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-ocultar alerta de éxito
        const successAlert = document.getElementById('alert-success');
        if (successAlert) {
            setTimeout(function() {
                successAlert.style.transition = 'opacity 0.5s ease';
                successAlert.style.opacity = '0';
                setTimeout(function() {
                    successAlert.remove();
                }, 500);
            }, 5000);
        }

        // Auto-ocultar alerta de error
        const errorAlert = document.getElementById('alert-error');
        if (errorAlert) {
            setTimeout(function() {
                errorAlert.style.transition = 'opacity 0.5s ease';
                errorAlert.style.opacity = '0';
                setTimeout(function() {
                    errorAlert.remove();
                }, 500);
            }, 5000);
        }
    });
</script>
@endsection



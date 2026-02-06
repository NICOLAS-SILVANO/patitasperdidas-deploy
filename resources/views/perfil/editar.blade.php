{{--
    Vista de Edición de Perfil
    Permite al usuario actualizar su información personal con confirmación para suspender cuenta
--}}
@extends('layouts.app')

@section('content')
<div class="profile-shell">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                {{-- Mensajes de éxito/error --}}
                @if (session('exito'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>¡Éxito!</strong> {{ session('exito') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error:</strong> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                    </div>
                @endif

                <div class="profile-card">
                    <header class="profile-card__header">
                        <h1 class="profile-card__title">Mi Perfil</h1>
                        <p class="text-muted">Actualiza tu información personal</p>
                    </header>

                    <form method="POST" action="{{ route('perfil.actualizar') }}" class="profile-form">
                        @csrf
                        @method('PUT')

                        {{-- Información Personal --}}
                        <div class="profile-section">
                            <h2 class="profile-section__title">Información Personal</h2>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="nombres" class="form-label">Nombre(s) <span class="text-danger">*</span></label>
                                    <input
                                        id="nombres"
                                        type="text"
                                        class="form-control @error('nombres') is-invalid @enderror"
                                        name="nombres"
                                        value="{{ old('nombres', $usuario->nombres) }}"
                                        required
                                        autofocus>
                                    @error('nombres')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="apellidos" class="form-label">Apellido(s)</label>
                                    <input
                                        id="apellidos"
                                        type="text"
                                        class="form-control @error('apellidos') is-invalid @enderror"
                                        name="apellidos"
                                        value="{{ old('apellidos', $usuario->apellidos) }}">
                                    @error('apellidos')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="correo_electronico" class="form-label">Correo electrónico <span class="text-danger">*</span></label>
                                    <input
                                        id="correo_electronico"
                                        type="email"
                                        class="form-control @error('correo_electronico') is-invalid @enderror"
                                        name="correo_electronico"
                                        value="{{ old('correo_electronico', $usuario->correo_electronico) }}"
                                        required>
                                    @error('correo_electronico')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="telefono" class="form-label">Teléfono</label>
                                    <input
                                        id="telefono"
                                        type="tel"
                                        class="form-control @error('telefono') is-invalid @enderror"
                                        name="telefono"
                                        value="{{ old('telefono', $usuario->telefono) }}"
                                        placeholder="+52 444 123 4567">
                                    @error('telefono')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Información de Cuenta --}}
                        <div class="profile-section">
                            <h2 class="profile-section__title">Información de Cuenta</h2>

                            <div class="profile-info-grid">
                                <div class="profile-info-item">
                                    <span class="profile-info-label">Fecha de registro:</span>
                                    <span class="profile-info-value">{{ $usuario->fecha_registro->format('d/m/Y') }}</span>
                                </div>

                                @if($usuario->id_google)
                                    <div class="profile-info-item">
                                        <span class="profile-info-label">Cuenta conectada:</span>
                                        <span class="profile-info-value">
                                            <img src="{{ asset('images/auth/google-logo.svg') }}" alt="Google" class="profile-provider-icon">
                                            Google
                                        </span>
                                    </div>
                                @endif

                                @if($usuario->id_facebook)
                                    <div class="profile-info-item">
                                        <span class="profile-info-label">Cuenta conectada:</span>
                                        <span class="profile-info-value">
                                            <img src="{{ asset('images/auth/facebook-logo.svg') }}" alt="Facebook" class="profile-provider-icon">
                                            Facebook
                                        </span>
                                    </div>
                                @endif

                                @if($usuario->correo_verificado_en)
                                    <div class="profile-info-item">
                                        <span class="profile-info-label">Estado de verificación:</span>
                                        <span class="profile-info-value profile-info-value--verified">
                                            ✓ Correo verificado
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Botones de Acción --}}
                        <div class="profile-actions">
                            <button type="submit" class="profile-btn profile-btn--primary">
                                Guardar Cambios
                            </button>

                            <button
                                type="button"
                                class="profile-btn profile-btn--danger"
                                data-bs-toggle="modal"
                                data-bs-target="#suspendAccountModal">
                                Suspender Cuenta
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal de Confirmación para Suspender Cuenta --}}
<div class="modal fade" id="suspendAccountModal" tabindex="-1" aria-labelledby="suspendAccountModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="suspendAccountModalLabel">⚠️ Confirmar Suspensión de Cuenta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <p><strong>¿Estás seguro de que deseas suspender tu cuenta?</strong></p>
                <p>Al suspender tu cuenta:</p>
                <ul class="suspend-warning-list">
                    <li>Tu cuenta será <strong>desactivada inmediatamente</strong></li>
                    <li>No podrás acceder a la plataforma</li>
                    <li>Tu cuenta será <strong>eliminada permanentemente en 3 meses</strong></li>
                    <li>Para reactivar tu cuenta antes de la eliminación, contacta a soporte</li>
                </ul>
                <div class="alert alert-warning" role="alert">
                    <strong>Esta acción no se puede deshacer fácilmente.</strong> Considera bien tu decisión.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <form method="POST" action="{{ route('perfil.suspender') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger">Sí, Suspender Cuenta</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection



{{--
    Vista de Edición de Perfil
    Formato simple usando auth-card y auth-form
--}}
@extends('layouts.app')

@section('title', 'Editar Perfil')

@section('content')
<div class="auth-shell">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                @if(session('success'))
                    <div class="perfil-alert perfil-alert--success d-flex align-items-start gap-2" role="status" aria-live="polite">
                        <i class="bi bi-check-circle-fill text-success" aria-hidden="true"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="perfil-alert perfil-alert--danger d-flex align-items-start gap-2" role="alert">
                        <i class="bi bi-exclamation-octagon-fill text-danger" aria-hidden="true"></i>
                        <div>{{ session('error') }}</div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="perfil-alert perfil-alert--danger d-flex align-items-start gap-2" role="alert">
                        <i class="bi bi-bug-fill text-danger" aria-hidden="true"></i>
                        <div>
                            <strong>Hay errores en el formulario:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                {{-- Card con formulario --}}
                <div class="auth-card">
                    <div class="auth-card__header">
                        <h1 class="auth-card__title d-flex align-items-center gap-2">
                            <i class="bi bi-person-gear text-primary" aria-hidden="true"></i>
                            <span>Editar Perfil</span>
                        </h1>
                    </div>

                    <form method="POST" action="{{ route('perfil.actualizar') }}" enctype="multipart/form-data" class="auth-form">
                        @csrf
                        @method('PUT')

                        {{-- Foto de perfil --}}
                        <div class="mb-4">
                            <div class="form-label text-center d-block d-flex justify-content-center align-items-center gap-2">
                                <i class="bi bi-camera-fill text-primary" aria-hidden="true"></i>
                                <span>Foto de Perfil</span>
                            </div>
                            <div class="d-flex flex-column align-items-center gap-3 mb-3">
                                @if(auth()->user()->foto_perfil)
                                    <img src="{{ Storage::url(auth()->user()->foto_perfil) }}" 
                                         alt="Foto actual" 
                                         class="rounded-circle"
                                         style="width: 120px; height: 120px; object-fit: cover; border: 4px solid var(--pp-primary);">
                                @elseif(auth()->user()->avatar_url)
                                    <img src="{{ auth()->user()->avatar_url }}" 
                                         alt="Avatar" 
                                         class="rounded-circle"
                                         style="width: 120px; height: 120px; object-fit: cover; border: 4px solid var(--pp-primary);">
                                @else
                                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                                         style="width: 120px; height: 120px; background: var(--pp-primary); color: #fff; font-size: 2.5rem; font-weight: 700;">
                                        {{ strtoupper(substr(auth()->user()->nombres, 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                            <input 
                                type="file" 
                                class="form-control @error('foto_perfil') is-invalid @enderror" 
                                name="foto_perfil"
                                accept="image/*">
                            <small class="text-muted">Formatos: JPG, PNG. Tamaño máximo: 2MB</small>
                            @error('foto_perfil')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Nombres --}}
                        <div class="mb-3">
                            <label for="nombres" class="form-label">Nombre(s)</label>
                            <input 
                                type="text" 
                                class="form-control @error('nombres') is-invalid @enderror" 
                                id="nombres" 
                                name="nombres"
                                value="{{ old('nombres', auth()->user()->nombres) }}"
                                required>
                            @error('nombres')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Apellidos --}}
                        <div class="mb-3">
                            <label for="apellidos" class="form-label">Apellido(s)</label>
                            <input 
                                type="text" 
                                class="form-control @error('apellidos') is-invalid @enderror" 
                                id="apellidos" 
                                name="apellidos"
                                value="{{ old('apellidos', auth()->user()->apellidos) }}">
                            @error('apellidos')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Correo --}}
                        <div class="mb-3">
                            <label for="correo_electronico" class="form-label">Correo Electrónico</label>
                            @php
                                $esOAuth = auth()->user()->proveedor?->esOAuth();
                            @endphp
                            <input 
                                type="email" 
                                class="form-control @error('correo_electronico') is-invalid @enderror" 
                                id="correo_electronico" 
                                name="correo_electronico"
                                value="{{ old('correo_electronico', auth()->user()->correo_electronico) }}"
                                @if($esOAuth) readonly @endif
                                required>
                            @if($esOAuth)
                                <small class="text-muted d-block mt-1">
                                    Este correo está vinculado a tu cuenta de {{ auth()->user()->proveedor->value }} y no puede modificarse desde aquí.
                                </small>
                            @endif
                            @error('correo_electronico')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Teléfono --}}
                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input 
                                type="tel" 
                                class="form-control @error('telefono') is-invalid @enderror" 
                                id="telefono" 
                                name="telefono"
                                value="{{ old('telefono', auth()->user()->telefono) }}"
                                maxlength="15"
                                minlength="10"
                                pattern="[0-9]{10,15}"
                                inputmode="numeric"
                                data-phone-only="true"
                                data-phone-feedback-id="telefono-feedback-perfil"
                                @error('telefono') data-server-error="true" @enderror
                                placeholder="Ej. 4441234567">
                            @error('telefono')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div id="telefono-feedback-perfil" class="invalid-feedback d-none"></div>
                        </div>

                        {{-- Biografía --}}
                        <div class="mb-4">
                            <label for="biografia" class="form-label">Biografía</label>
                            <textarea 
                                class="form-control @error('biografia') is-invalid @enderror" 
                                id="biografia" 
                                name="biografia"
                                rows="4"
                                placeholder="Cuéntanos un poco sobre ti y tus mascotas...">{{ old('biografia', auth()->user()->biografia) }}</textarea>
                            @error('biografia')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Cambio de contraseña (solo usuarios locales) --}}
                        @if(auth()->user()->proveedor->value === 'local')
                        <div class="auth-password-panel">
                            <button type="button"
                                class="auth-password-panel__toggle d-flex align-items-center justify-content-between"
                                data-bs-toggle="collapse"
                                data-bs-target="#seccionContrasena"
                                aria-expanded="false">
                                <span class="auth-password-panel__sub d-flex align-items-center gap-2">
                                    <i class="bi bi-key-fill" aria-hidden="true"></i>
                                    <span>Cambiar contraseña (opcional)</span>
                                </span>
                                <i class="bi bi-chevron-down auth-password-panel__chevron" aria-hidden="true"></i>
                            </button>

                            <div class="collapse" id="seccionContrasena">
                                <div class="auth-password-panel__body">
                                    <div class="auth-password-fields">
                                        <div>
                                            <label for="contrasena_actual" class="form-label">Contraseña actual</label>
                                            <input
                                                type="password"
                                                class="form-control @error('contrasena_actual') is-invalid @enderror"
                                                id="contrasena_actual"
                                                name="contrasena_actual"
                                                autocomplete="current-password">
                                            @error('contrasena_actual')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div>
                                            <label for="nueva_contrasena" class="form-label">Nueva contraseña</label>
                                            <input
                                                type="password"
                                                class="form-control @error('nueva_contrasena') is-invalid @enderror"
                                                id="nueva_contrasena"
                                                name="nueva_contrasena"
                                                autocomplete="new-password">
                                            <small class="text-muted">Mínimo 8 caracteres.</small>
                                            @error('nueva_contrasena')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div>
                                            <label for="nueva_contrasena_confirmation" class="form-label">Confirmar nueva contraseña</label>
                                            <input
                                                type="password"
                                                class="form-control"
                                                id="nueva_contrasena_confirmation"
                                                name="nueva_contrasena_confirmation"
                                                autocomplete="new-password">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Abrir sección si hay errores de contraseña --}}
                        @if($errors->has('contrasena_actual') || $errors->has('nueva_contrasena'))
                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                var el = document.getElementById('seccionContrasena');
                                if (el) { new bootstrap.Collapse(el, { show: true }); }
                            });
                        </script>
                        @endif
                        @endif

                        {{-- Botón guardar --}}
                        <button type="submit" class="auth-primary-btn w-100 d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-save-fill" aria-hidden="true"></i>
                            <span>Guardar Cambios</span>
                        </button>

                        {{-- Link volver --}}
                        <div class="text-center mt-3">
                            <a href="{{ route('perfil.ver') }}" class="auth-footer__link">
                                <i class="bi bi-arrow-left-short me-1" aria-hidden="true"></i>
                                Volver a mi perfil
                            </a>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection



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
                    <div class="perfil-alert perfil-alert--success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="perfil-alert perfil-alert--danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="perfil-alert perfil-alert--danger">
                        <strong>Hay errores en el formulario:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Card con formulario --}}
                <div class="auth-card">
                    <div class="auth-card__header">
                        <h1 class="auth-card__title">Editar Perfil</h1>
                    </div>

                    <form method="POST" action="{{ route('perfil.actualizar') }}" enctype="multipart/form-data" class="auth-form">
                        @csrf
                        @method('PUT')

                        {{-- Foto de perfil --}}
                        <div class="mb-4">
                            <label class="form-label text-center d-block">Foto de Perfil</label>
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
                            <input 
                                type="email" 
                                class="form-control @error('correo_electronico') is-invalid @enderror" 
                                id="correo_electronico" 
                                name="correo_electronico"
                                value="{{ old('correo_electronico', auth()->user()->correo_electronico) }}"
                                required>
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
                                placeholder="+52 444 123 4567">
                            @error('telefono')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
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
                                class="auth-password-panel__toggle"
                                data-bs-toggle="collapse"
                                data-bs-target="#seccionContrasena"
                                aria-expanded="false">
                                <span class="auth-password-panel__sub">Cambiar contraseña (opcional)</span>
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
                        <button type="submit" class="auth-primary-btn w-100">
                            Guardar Cambios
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



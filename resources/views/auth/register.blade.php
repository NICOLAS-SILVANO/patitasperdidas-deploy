@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">{{ __('Registro de Usuario') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row mb-3">
                            <label for="foto_perfil" class="col-md-4 col-form-label text-md-end">{{ __('Foto de Perfil') }}</label>

                            <div class="col-md-6">
                                <input id="foto_perfil" type="file" class="form-control @error('foto_perfil') is-invalid @enderror" name="foto_perfil" accept="image/*">

                                @error('foto_perfil')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                <small class="text-muted">Opcional - Máximo 2MB</small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="nombres" class="col-md-4 col-form-label text-md-end">{{ __('Nombre(s)') }} <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <input id="nombres" type="text" class="form-control @error('nombres') is-invalid @enderror" name="nombres" value="{{ old('nombres') }}" required autocomplete="given-name" autofocus>

                                @error('nombres')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="apellidos" class="col-md-4 col-form-label text-md-end">{{ __('Apellidos') }} <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <input id="apellidos" type="text" class="form-control @error('apellidos') is-invalid @enderror" name="apellidos" value="{{ old('apellidos') }}" required autocomplete="family-name">

                                @error('apellidos')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="curp" class="col-md-4 col-form-label text-md-end">{{ __('CURP') }} <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <input id="curp" type="text" class="form-control @error('curp') is-invalid @enderror" name="curp" value="{{ old('curp') }}" required maxlength="18" style="text-transform: uppercase;">

                                @error('curp')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                <small class="text-muted">18 caracteres</small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="correo_electronico" class="col-md-4 col-form-label text-md-end">{{ __('Correo Electrónico') }} <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <input id="correo_electronico" type="email" class="form-control @error('correo_electronico') is-invalid @enderror" name="correo_electronico" value="{{ old('correo_electronico') }}" required autocomplete="email">

                                @error('correo_electronico')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="codigo_postal" class="col-md-4 col-form-label text-md-end">{{ __('Código Postal') }} <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <input id="codigo_postal" type="text" class="form-control @error('codigo_postal') is-invalid @enderror" name="codigo_postal" value="{{ old('codigo_postal') }}" required maxlength="5" pattern="[0-9]{5}">

                                @error('codigo_postal')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                <small class="text-muted">5 dígitos</small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="contrasena" class="col-md-4 col-form-label text-md-end">{{ __('Contraseña') }} <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <input id="contrasena" type="password" class="form-control @error('contrasena') is-invalid @enderror" name="contrasena" required autocomplete="new-password">

                                @error('contrasena')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="contrasena-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirmar Contraseña') }} <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <input id="contrasena-confirm" type="password" class="form-control" name="contrasena_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Registrarse') }}
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Divider -->
                    <div class="row mt-4 mb-3">
                        <div class="col-md-8 offset-md-4">
                            <div class="d-flex align-items-center">
                                <hr class="flex-grow-1">
                                <span class="px-3 text-muted">o regístrate con</span>
                                <hr class="flex-grow-1">
                            </div>
                        </div>
                    </div>

                    <!-- Google Register Button -->
                    <div class="row mb-3">
                        <div class="col-md-8 offset-md-4">
                            <a href="{{ route('google.login') }}" class="btn btn-google">
                                <img src="{{ asset('images/auth/google-logo.svg') }}" alt="Google logo" class="google-icon">
                                <span>Registrarse con Google</span>
                            </a>
                        </div>
                    </div>

                    <!-- Facebook Register Button -->
                    <div class="row mb-3">
                        <div class="col-md-8 offset-md-4">
                            <a href="{{ route('facebook.login') }}" class="btn btn-facebook">
                                <img src="{{ asset('images/auth/facebook-logo.svg') }}" alt="Facebook logo" class="facebook-icon">
                                <span>Registrarse con Facebook</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
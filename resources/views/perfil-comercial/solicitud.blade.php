@extends('layouts.app')

@section('title', 'Únete como Socio Comercial - ' . config('app.name'))

@section('content')
<div class="auth-shell">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                {{-- Cabecera --}}
                <div class="text-center mb-4">
                    <span style="font-size: 3rem;">🏪</span>
                    <h1 class="fw-bold mt-2" style="color: var(--pp-primary);">Únete como Socio Comercial</h1>
                    <p class="text-muted">Publica tus productos y servicios para la comunidad de amantes de mascotas.</p>
                    <div class="d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill"
                         style="background: var(--pp-sage-light, #e8f5e9); color: var(--pp-sage);">
                        <strong>$45 MXN / mes</strong>
                        <span class="text-muted small">· Pago manual (transferencia u OXXO)</span>
                    </div>
                </div>

                <div class="auth-card">
                    <div class="auth-card__header">
                        <h2 class="auth-card__title">Datos de tu negocio</h2>
                        <p class="text-muted small mb-0">Paso 1 de 2 — Información del negocio</p>
                    </div>

                    @if($errors->any())
                        <div class="perfil-alert perfil-alert--danger">
                            <strong>Por favor corrige los siguientes errores:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('comercial.guardar') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Nombre y tipo de negocio --}}
                        <div class="row">
                            <div class="col-md-7 mb-3">
                                <label for="nombre_negocio" class="form-label">
                                    Nombre del negocio <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control @error('nombre_negocio') is-invalid @enderror"
                                       id="nombre_negocio" name="nombre_negocio"
                                       value="{{ old('nombre_negocio') }}"
                                       required placeholder="Ej: Veterinaria Patitas Felices">
                                @error('nombre_negocio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-5 mb-3">
                                <label for="tipo_negocio" class="form-label">
                                    Tipo de negocio <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('tipo_negocio') is-invalid @enderror"
                                        id="tipo_negocio" name="tipo_negocio" required>
                                    <option value="">Selecciona...</option>
                                    @foreach($tipos as $tipo)
                                        <option value="{{ $tipo->value }}"
                                                @selected(old('tipo_negocio') === $tipo->value)>
                                            {{ $tipo->icono() }} {{ $tipo->etiqueta() }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('tipo_negocio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Eslogan --}}
                        <div class="mb-3">
                            <label for="eslogan" class="form-label">Eslogan</label>
                            <input type="text"
                                   class="form-control @error('eslogan') is-invalid @enderror"
                                   id="eslogan" name="eslogan"
                                   value="{{ old('eslogan') }}"
                                   placeholder="Ej: Tu amigo peludo en buenas manos">
                            @error('eslogan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Descripción --}}
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción del negocio</label>
                            <textarea class="form-control @error('descripcion') is-invalid @enderror"
                                      id="descripcion" name="descripcion"
                                      rows="3"
                                      placeholder="Cuéntanos qué ofreces, tu experiencia, especialidades...">{{ old('descripcion') }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Contacto --}}
                        <hr class="my-3">
                        <h6 class="fw-semibold mb-3">Información de contacto</h6>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="telefono_negocio" class="form-label">
                                    Teléfono del negocio <span class="text-danger">*</span>
                                </label>
                                <input type="tel"
                                       class="form-control @error('telefono_negocio') is-invalid @enderror"
                                       id="telefono_negocio" name="telefono_negocio"
                                       value="{{ old('telefono_negocio', $usuario->telefono ?? '') }}"
                                       required placeholder="+52 81 1234 5678">
                                @error('telefono_negocio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="whatsapp" class="form-label">WhatsApp</label>
                                <input type="tel"
                                       class="form-control @error('whatsapp') is-invalid @enderror"
                                       id="whatsapp" name="whatsapp"
                                       value="{{ old('whatsapp') }}"
                                       placeholder="+52 81 1234 5678">
                                @error('whatsapp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="correo_negocio" class="form-label">Correo del negocio</label>
                                <input type="email"
                                       class="form-control @error('correo_negocio') is-invalid @enderror"
                                       id="correo_negocio" name="correo_negocio"
                                       value="{{ old('correo_negocio', $usuario->correo_electronico ?? '') }}"
                                       placeholder="contacto@minegocio.com">
                                @error('correo_negocio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="sitio_web" class="form-label">Sitio web</label>
                                <input type="url"
                                       class="form-control @error('sitio_web') is-invalid @enderror"
                                       id="sitio_web" name="sitio_web"
                                       value="{{ old('sitio_web') }}"
                                       placeholder="https://www.minegocio.com">
                                @error('sitio_web')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- RFC --}}
                        <div class="mb-3">
                            <label for="rfc" class="form-label">RFC <small class="text-muted">(opcional)</small></label>
                            <input type="text"
                                   class="form-control @error('rfc') is-invalid @enderror"
                                   id="rfc" name="rfc"
                                   value="{{ old('rfc') }}"
                                   maxlength="20" placeholder="XAXX010101000">
                            @error('rfc')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Logo y banner --}}
                        <hr class="my-3">
                        <h6 class="fw-semibold mb-3">Imagen del negocio</h6>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="logo" class="form-label">Logo <small class="text-muted">JPG/PNG máx. 2MB</small></label>
                                <input type="file"
                                       class="form-control @error('logo') is-invalid @enderror"
                                       id="logo" name="logo"
                                       accept="image/jpeg,image/jpg,image/png">
                                @error('logo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="banner" class="form-label">Banner <small class="text-muted">JPG/PNG máx. 4MB</small></label>
                                <input type="file"
                                       class="form-control @error('banner') is-invalid @enderror"
                                       id="banner" name="banner"
                                       accept="image/jpeg,image/jpg,image/png">
                                @error('banner')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="{{ route('perfil.ver') }}" class="btn btn-link text-muted">Cancelar</a>
                            <button type="submit" class="btn btn-primary px-5">
                                Continuar al pago →
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

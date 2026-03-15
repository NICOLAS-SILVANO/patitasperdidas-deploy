@extends('layouts.app')

@section('title', 'Editar mi perfil comercial - ' . config('app.name'))

@section('content')
<div class="editar-perfil-container">
    <div class="container py-4" style="max-width: 720px;">
        <div class="mb-4">
            <a href="{{ route('comercial.dashboard') }}" class="text-decoration-none text-muted small">
                ← Regresar a mi negocio
            </a>
        </div>

        <div class="editar-perfil-card">
            <div class="editar-perfil-header">
                <h1>Editar perfil comercial</h1>
                <p>Actualiza la información pública de tu negocio.</p>
            </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('comercial.actualizar') }}"
          enctype="multipart/form-data"
          class="d-flex flex-column gap-4">
        @csrf
        @method('PUT')

        {{-- Nombre del negocio --}}
        <div>
            <label for="nombre_negocio" class="form-label fw-semibold">
                Nombre del negocio <span class="text-danger">*</span>
            </label>
            <input type="text"
                   id="nombre_negocio"
                   name="nombre_negocio"
                   value="{{ old('nombre_negocio', $perfil->nombre_negocio) }}"
                   class="form-control @error('nombre_negocio') is-invalid @enderror"
                   required>
            @error('nombre_negocio')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Tipo de negocio --}}
        <div>
            <label for="tipo_negocio" class="form-label fw-semibold">
                Tipo de negocio <span class="text-danger">*</span>
            </label>
            <select id="tipo_negocio"
                    name="tipo_negocio"
                    class="form-select @error('tipo_negocio') is-invalid @enderror"
                    required>
                <option value="">Selecciona una categoría…</option>
                @foreach(\App\Enums\BusinessType::cases() as $tipo)
                    <option value="{{ $tipo->value }}"
                        {{ old('tipo_negocio', $perfil->tipo_negocio?->value) === $tipo->value ? 'selected' : '' }}>
                        {{ $tipo->icono() }} {{ $tipo->etiqueta() }}
                    </option>
                @endforeach
            </select>
            @error('tipo_negocio')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Descripción --}}
        <div>
            <label for="descripcion" class="form-label fw-semibold">
                Descripción <span class="text-danger">*</span>
            </label>
            <textarea id="descripcion"
                      name="descripcion"
                      rows="4"
                      class="form-control @error('descripcion') is-invalid @enderror"
                      required
                      placeholder="Describe a qué se dedica tu negocio, qué productos/servicios ofreces…">{{ old('descripcion', $perfil->descripcion) }}</textarea>
            @error('descripcion')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Contacto --}}
        <fieldset class="border rounded-3 p-3">
            <legend class="fw-semibold fs-6 float-none w-auto px-2">Datos de contacto</legend>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="telefono_negocio" class="form-label">
                        Teléfono del negocio <span class="text-danger">*</span>
                    </label>
                    <input type="tel"
                           id="telefono_negocio"
                           name="telefono_negocio"
                           value="{{ old('telefono_negocio', $perfil->telefono_negocio) }}"
                           class="form-control @error('telefono_negocio') is-invalid @enderror"
                           required
                           placeholder="10 dígitos">
                    @error('telefono_negocio')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="whatsapp" class="form-label">
                        WhatsApp <span class="text-danger">*</span>
                    </label>
                    <input type="tel"
                           id="whatsapp"
                           name="whatsapp"
                           value="{{ old('whatsapp', $perfil->whatsapp) }}"
                           class="form-control @error('whatsapp') is-invalid @enderror"
                           required
                           placeholder="10 dígitos">
                    @error('whatsapp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="correo_negocio" class="form-label">
                        Correo del negocio <span class="text-danger">*</span>
                    </label>
                    <input type="email"
                           id="correo_negocio"
                           name="correo_negocio"
                           value="{{ old('correo_negocio', $perfil->correo_negocio) }}"
                           class="form-control @error('correo_negocio') is-invalid @enderror"
                           required>
                    @error('correo_negocio')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="facebook_negocio" class="form-label">
                        Facebook
                    </label>
                    <input type="url"
                           id="facebook_negocio"
                           name="facebook_negocio"
                           value="{{ old('facebook_negocio', $perfil->facebook_negocio) }}"
                           class="form-control @error('facebook_negocio') is-invalid @enderror"
                           placeholder="https://www.facebook.com/...">
                    @error('facebook_negocio')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </fieldset>

        {{-- RFC --}}
        <div>
            <label for="rfc" class="form-label fw-semibold">
                RFC
            </label>
            <input type="text"
                   id="rfc"
                   name="rfc"
                   value="{{ old('rfc', $perfil->rfc) }}"
                   class="form-control @error('rfc') is-invalid @enderror"
                   maxlength="20"
                   placeholder="XAXX010101000">
            @error('rfc')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Horarios --}}
        <div>
            <label for="horarios" class="form-label fw-semibold">
                Horarios de atención <span class="text-danger">*</span>
            </label>
            <textarea id="horarios"
                      name="horarios"
                      rows="4"
                      class="form-control @error('horarios') is-invalid @enderror"
                      required
                      placeholder="Formato sugerido:&#10;Lunes a viernes: 9:00 AM - 6:00 PM&#10;Sábado: 10:00 AM - 2:00 PM&#10;Domingo: Cerrado">{{ old('horarios', $perfil->horarios) }}</textarea>
            <small class="text-muted">Especifica los horarios en que atiendes a tus clientes</small>
            @error('horarios')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Logo --}}
        <div>
            <label for="logo" class="form-label fw-semibold">Logo</label>
            @if($perfil->logo)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $perfil->logo) }}"
                         alt="Logo actual"
                         class="rounded-circle border"
                         style="width: 64px; height: 64px; object-fit: cover;">
                    <span class="small text-muted ms-2">Logo actual · sube uno nuevo para reemplazarlo</span>
                </div>
            @endif
            <input type="file"
                   id="logo"
                   name="logo"
                   class="form-control @error('logo') is-invalid @enderror"
                   accept="image/*">
            <div class="form-text">JPG, PNG, WEBP · máximo 2 MB</div>
            @error('logo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Banner --}}
        <div>
            <label for="banner" class="form-label fw-semibold">Banner</label>
            @if($perfil->banner)
                <div class="mb-2 rounded-3 overflow-hidden" style="max-height: 80px;">
                    <img src="{{ asset('storage/' . $perfil->banner) }}"
                         alt="Banner actual"
                         style="width: 100%; object-fit: cover; max-height: 80px;">
                </div>
                <div class="small text-muted mb-2">Banner actual · sube uno nuevo para reemplazarlo</div>
            @endif
            <input type="file"
                   id="banner"
                   name="banner"
                   class="form-control @error('banner') is-invalid @enderror"
                   accept="image/*">
            <div class="form-text">JPG, PNG, WEBP · máximo 5 MB · recomendado 1200×300 px</div>
            @error('banner')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Botones --}}
        <div class="d-flex gap-3">
            <button type="submit"
                    class="btn px-4"
                    style="background: var(--pp-primary); color: white; font-weight: 600;">
                Guardar cambios
            </button>
            <a href="{{ route('comercial.dashboard') }}" class="btn btn-outline-secondary">
                Cancelar
            </a>
        </div>

    </form>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Reportar Mascota Perdida - ' . config('app.name'))

{{-- Google Maps API --}}
@push('styles')
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" 
      integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" 
      crossorigin=""/>
<style>
#map {
    height: 400px;
    width: 100%;
    border-radius: 12px;
    border: 3px solid var(--pp-caramel);
    box-shadow: 0 4px 12px rgba(140, 91, 61, 0.3);
}
.map-container {
    width: 100%;
    max-width: 100%;
    overflow: hidden;
    border-radius: 12px;
}
.map-info {
    background-color: #fff8e6;
    border-left: 4px solid var(--pp-honey);
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1rem;
}
.modal {
    display: none;
    position: fixed;
    z-index: 1050;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.4);
}
.modal.show {
    display: block;
}
.modal-dialog {
    position: relative;
    width: auto;
    max-width: 500px;
    margin: 1.75rem auto;
}
.modal-content {
    position: relative;
    display: flex;
    flex-direction: column;
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
}
.modal-header {
    padding: 1.5rem;
    border-bottom: 1px solid #e9ecef;
}
.modal-body {
    padding: 1.5rem;
}
.modal-footer {
    padding: 1rem 1.5rem;
    border-top: 1px solid #e9ecef;
    display: flex;
    gap: 0.5rem;
    justify-content: flex-end;
}
</style>
@endpush

@section('content')
<div class="auth-shell">
    <div class="container">
        
        <div class="row justify-content-center">
            <div class="col-md-10">
                
                {{-- Card de reporte de pérdida --}}
                <div class="auth-card">
                    <div class="auth-card__header">
                        <h1 class="auth-card__title">Reportar Mascota Perdida</h1>
                        <p class="text-muted mb-0">Completa la información para publicar el reporte de pérdida</p>
                    </div>

                    {{-- Información de la mascota (context) --}}
                    <div class="perfil-alert perfil-alert--success mb-4">
                        <div class="d-flex align-items-center gap-3">
                            @if($mascota->foto_principal)
                                <img src="{{ $mascota->foto_url }}" 
                                     alt="{{ $mascota->nombre }}" 
                                     style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 3px solid var(--pp-coffee-base);">
                            @endif
                            <div>
                                <h3 class="mb-1" style="color: var(--pp-coffee-dark); font-size: 1.3rem;">{{ $mascota->nombre }}</h3>
                                <p class="mb-0" style="color: var(--pp-coffee-mid);">
                                    {{ ucfirst($mascota->tipo) }} 
                                    @if($mascota->raza) - {{ $mascota->raza }} @endif
                                    @if($mascota->color_primario) - {{ $mascota->color_primario }} @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Errores de validación --}}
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

                    {{-- Formulario de reporte --}}
                    <form action="{{ route('mascotas.procesar-reporte', $mascota) }}" method="POST">
                        @csrf

                        {{-- Circunstancias de la pérdida --}}
                        <div class="mb-4">
                            <label for="descripcion" class="form-label">
                                ¿Cómo se perdió? <span class="text-danger">*</span>
                            </label>
                            <textarea 
                                class="form-control @error('descripcion') is-invalid @enderror" 
                                id="descripcion" 
                                name="descripcion" 
                                rows="4"
                                required
                                maxlength="1000"
                                placeholder="Describe las circunstancias de la pérdida: ¿cuándo?, ¿dónde?, ¿qué pasó?">{{ old('descripcion') }}</textarea>
                            <small class="text-muted">Máximo 1000 caracteres</small>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Fecha de pérdida --}}
                        <div class="mb-3">
                            <label for="fecha_perdida" class="form-label">
                                Fecha de pérdida <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="date" 
                                class="form-control @error('fecha_perdida') is-invalid @enderror" 
                                id="fecha_perdida" 
                                name="fecha_perdida" 
                                value="{{ old('fecha_perdida', date('Y-m-d')) }}"
                                max="{{ date('Y-m-d') }}"
                                required>
                            @error('fecha_perdida')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">

                        <h4 class="mb-3" style="color: var(--pp-coffee-dark);">Ubicación de la Pérdida</h4>

                        {{-- Última ubicación conocida --}}
                        <div class="mb-3">
                            <label for="lugar_descripcion" class="form-label">
                                Última ubicación conocida <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('lugar_descripcion') is-invalid @enderror" 
                                id="lugar_descripcion" 
                                name="lugar_descripcion" 
                                value="{{ old('lugar_descripcion') }}"
                                required
                                placeholder="Ej: Parque Central, cerca de la tienda XYZ">
                            @error('lugar_descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Ciudad y Estado/Provincia --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="ciudad" class="form-label">
                                        Ciudad <span class="text-danger">*</span>
                                    </label>
                                    <input 
                                        type="text" 
                                        class="form-control @error('ciudad') is-invalid @enderror" 
                                        id="ciudad" 
                                        name="ciudad" 
                                        value="{{ old('ciudad') }}"
                                        required
                                        placeholder="Ej: Monterrey">
                                    @error('ciudad')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="estado_provincia" class="form-label">
                                        Estado/Provincia <span class="text-danger">*</span>
                                    </label>
                                    <input 
                                        type="text" 
                                        class="form-control @error('estado_provincia') is-invalid @enderror" 
                                        id="estado_provincia" 
                                        name="estado_provincia" 
                                        value="{{ old('estado_provincia') }}"
                                        required
                                        placeholder="Ej: Nuevo León">
                                    @error('estado_provincia')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Mapa de Google Maps para ubicación exacta --}}
                        <div class="mb-4">
                            <h5 class="mb-3" style="color: var(--pp-coffee-dark); font-weight: 700;">
                                Ubicación Exacta en el Mapa <span class="text-danger">*</span>
                            </h5>
                            
                            <div class="map-info">
                                <strong>Selecciona la ubicación exacta donde se perdió tu mascota</strong>
                                <p class="mb-2 mt-2 small">Haz clic en el mapa para marcar la ubicación precisa, o usa el botón para obtener tu ubicación actual.</p>
                            </div>

                            <div class="mb-3">
                                <button type="button" 
                                        id="obtenerUbicacion" 
                                        class="btn w-100 mb-3"
                                        style="background-color: var(--pp-sage); color: white; font-weight: 600; border: none; padding: 0.9rem; border-radius: 10px;">
                                    Obtener Mi Ubicación Actual
                                </button>
                            </div>

                            <div id="map"></div>

                            {{-- Campos ocultos para coordenadas --}}
                            <input type="hidden" id="latitud" name="latitud" value="{{ old('latitud') }}" required>
                            <input type="hidden" id="longitud" name="longitud" value="{{ old('longitud') }}" required>
                            
                            <div id="coordenadasDisplay" class="mt-3 p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-caramel); display: none;">
                                <strong style="color: var(--pp-coffee-dark);">Ubicación Seleccionada:</strong>
                                <div class="mt-2">
                                    <small style="color: var(--pp-coffee-mid);">
                                        <strong>Latitud:</strong> <span id="latDisplay">-</span><br>
                                        <strong>Longitud:</strong> <span id="lonDisplay">-</span>
                                    </small>
                                </div>
                            </div>

                            @error('latitud')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                            @error('longitud')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Botón de Recompensa --}}
                        <div class="mb-4">
                            <button type="button" 
                                    id="btnAbrirRecompensa" 
                                    class="btn w-100"
                                    style="background-color: var(--pp-honey); color: white; font-weight: 600; border: none; padding: 1rem; border-radius: 10px; display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="white" viewBox="0 0 16 16">
                                    <path d="M4 10.781c.148 1.667 1.513 2.85 3.591 3.003V15h1.043v-1.216c2.27-.179 3.678-1.438 3.678-3.3 0-1.59-.947-2.51-2.956-3.028l-.722-.187V3.467c1.122.11 1.879.714 2.07 1.616h1.47c-.166-1.6-1.54-2.748-3.54-2.875V1H7.591v1.233c-1.939.23-3.27 1.472-3.27 3.156 0 1.454.966 2.483 2.661 2.917l.61.162v4.031c-1.149-.17-1.94-.8-2.131-1.718H4zm3.391-3.836c-1.043-.263-1.6-.825-1.6-1.616 0-.944.704-1.641 1.8-1.828v3.495l-.2-.05zm1.591 1.872c1.287.323 1.852.859 1.852 1.769 0 1.097-.826 1.828-2.2 1.939V8.73l.348.086z"/>
                                </svg>
                                <span id="btnRecompensaTexto">Ofrecer Recompensa (Opcional)</span>
                            </button>
                            <input type="hidden" id="recompensa" name="recompensa" value="0">
                            <input type="hidden" id="metodoPago" name="metodo_pago_recompensa" value="">
                            <div id="recompensaActual" class="mt-2 p-3 rounded" style="background-color: #fff8e6; border-left: 4px solid var(--pp-honey); display: none;">
                                <div class="mb-2">
                                    <strong style="color: var(--pp-coffee-dark);">Recompensa Ofrecida:</strong> 
                                    <span id="recompensaDisplay" style="color: var(--pp-honey); font-size: 1.2rem; font-weight: 700;">$0.00</span>
                                </div>
                                <div id="metodoPagoDisplay" style="display: none;">
                                    <strong style="color: var(--pp-coffee-dark); font-size: 0.9rem;">Método de pago:</strong> 
                                    <span id="metodoPagoTexto" style="color: var(--pp-coffee-mid); font-size: 0.9rem;"></span>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h4 class="mb-3" style="color: var(--pp-coffee-dark);">Información de Contacto</h4>
                        <p class="text-muted mb-3">Esta información será visible públicamente para que puedan contactarte</p>

                        {{-- Teléfono y Email de contacto --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="telefono_contacto" class="form-label">
                                        Teléfono de contacto <span class="text-danger">*</span>
                                    </label>
                                    <input 
                                        type="tel" 
                                        class="form-control @error('telefono_contacto') is-invalid @enderror" 
                                        id="telefono_contacto" 
                                        name="telefono_contacto" 
                                        value="{{ old('telefono_contacto', Auth::user()->telefono) }}"
                                        required
                                        placeholder="Ej: +52 81 1234 5678">
                                    @error('telefono_contacto')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="correo_contacto" class="form-label">
                                        Email de contacto <span class="text-danger">*</span>
                                    </label>
                                    <input 
                                        type="email" 
                                        class="form-control @error('correo_contacto') is-invalid @enderror" 
                                        id="correo_contacto" 
                                        name="correo_contacto" 
                                        value="{{ old('correo_contacto', Auth::user()->correo_electronico) }}"
                                        required
                                        placeholder="tu@email.com">
                                    @error('correo_contacto')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Aviso importante --}}
                        <div class="perfil-alert perfil-alert--danger mb-4">
                            <strong>Importante:</strong><br>
                            Al publicar este reporte, tu mascota será visible públicamente para que otras personas puedan ayudar a encontrarla. 
                            Tu información de contacto también será visible.
                        </div>

                        {{-- Botones de acción --}}
                        <div class="d-flex gap-2">
                            <a href="{{ route('mascotas.index') }}" 
                               class="btn" 
                               style="background-color: var(--pp-clay); color: white; font-weight: 600; border: none; padding: 0.75rem 2rem; border-radius: 50px; flex: 1;">
                                Cancelar
                            </a>
                            <button type="submit" 
                                    class="btn" 
                                    style="background-color: var(--pp-coffee-base); color: white; font-weight: 600; border: none; padding: 0.75rem 2rem; border-radius: 50px; flex: 2;">
                                Publicar Reporte de Pérdida
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Incluir modal de recompensa --}}
@include('mascotas.partials._modal_recompensa')

@endsection

{{-- Scripts --}}
@push('scripts')
@include('mascotas.partials._scripts_mapa')
@include('mascotas.partials._scripts_modal')
@endpush

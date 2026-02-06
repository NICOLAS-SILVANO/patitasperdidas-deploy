@extends('layouts.app')

@section('title', 'Reportar Mascota Perdida - ' . config('app.name'))

{{-- Google Maps API --}}
@push('styles')
<style>
#map {
    height: 400px;
    width: 100%;
    border-radius: 12px;
    border: 3px solid var(--pp-caramel);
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
                            <label for="circunstancias" class="form-label">
                                ¿Cómo se perdió? <span class="text-danger">*</span>
                            </label>
                            <textarea 
                                class="form-control @error('circunstancias') is-invalid @enderror" 
                                id="circunstancias" 
                                name="circunstancias" 
                                rows="4"
                                required
                                maxlength="1000"
                                placeholder="Describe las circunstancias de la pérdida: ¿cuándo?, ¿dónde?, ¿qué pasó?">{{ old('circunstancias') }}</textarea>
                            <small class="text-muted">Máximo 1000 caracteres</small>
                            @error('circunstancias')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Fecha de pérdida --}}
                        <div class="mb-3">
                            <label for="fecha_perdida_encontrada" class="form-label">
                                Fecha de pérdida <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="date" 
                                class="form-control @error('fecha_perdida_encontrada') is-invalid @enderror" 
                                id="fecha_perdida_encontrada" 
                                name="fecha_perdida_encontrada" 
                                value="{{ old('fecha_perdida_encontrada', date('Y-m-d')) }}"
                                max="{{ date('Y-m-d') }}"
                                required>
                            @error('fecha_perdida_encontrada')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">

                        <h4 class="mb-3" style="color: var(--pp-coffee-dark);">Ubicación de la Pérdida</h4>

                        {{-- Última ubicación conocida --}}
                        <div class="mb-3">
                            <label for="ultima_ubicacion_conocida" class="form-label">
                                Última ubicación conocida <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('ultima_ubicacion_conocida') is-invalid @enderror" 
                                id="ultima_ubicacion_conocida" 
                                name="ultima_ubicacion_conocida" 
                                value="{{ old('ultima_ubicacion_conocida') }}"
                                required
                                placeholder="Ej: Parque Central, cerca de la tienda XYZ">
                            @error('ultima_ubicacion_conocida')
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
                            <div id="recompensaActual" class="mt-2 p-3 rounded" style="background-color: #fff8e6; border-left: 4px solid var(--pp-honey); display: none;">
                                <strong style="color: var(--pp-coffee-dark);">Recompensa Ofrecida:</strong> 
                                <span id="recompensaDisplay" style="color: var(--pp-honey); font-size: 1.2rem; font-weight: 700;">$0.00</span>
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
                                    <label for="email_contacto" class="form-label">
                                        Email de contacto <span class="text-danger">*</span>
                                    </label>
                                    <input 
                                        type="email" 
                                        class="form-control @error('email_contacto') is-invalid @enderror" 
                                        id="email_contacto" 
                                        name="email_contacto" 
                                        value="{{ old('email_contacto', Auth::user()->correo_electronico) }}"
                                        required
                                        placeholder="tu@email.com">
                                    @error('email_contacto')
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
                                    class="auth-primary-btn" 
                                    style="flex: 2;">
                                Publicar Reporte de Pérdida
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal de Recompensa --}}
<div class="modal" id="modalRecompensa" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 style="color: var(--pp-coffee-dark); font-weight: 700; margin: 0;">Ofrecer Recompensa</h5>
            </div>
            <div class="modal-body">
                <p style="color: var(--pp-coffee-mid); margin-bottom: 1.5rem;">
                    Ofrecer una recompensa puede motivar a más personas a ayudar en la búsqueda de tu mascota.
                </p>
                <label for="montoRecompensa" class="form-label" style="font-weight: 600; color: var(--pp-coffee-dark);">
                    Monto de la Recompensa
                </label>
                <div class="input-group" style="margin-bottom: 1rem;">
                    <span class="input-group-text" style="background-color: var(--pp-honey); color: white; font-weight: 700; font-size: 1.2rem;">$</span>
                    <input type="number" 
                           class="form-control" 
                           id="montoRecompensa" 
                           step="100"
                           min="0"
                           value="0"
                           placeholder="Ej: 1000"
                           style="font-size: 1.2rem; font-weight: 600;">
                </div>
                <small style="color: var(--pp-coffee-mid);">
                    Montos sugeridos: $500, $1,000, $2,000, $5,000
                </small>
            </div>
            <div class="modal-footer">
                <button type="button" 
                        class="btn" 
                        onclick="cerrarModalRecompensa()"
                        style="background-color: var(--pp-clay); color: white; font-weight: 600; border: none; padding: 0.7rem 1.5rem; border-radius: 8px;">
                    Cancelar
                </button>
                <button type="button" 
                        class="btn"
                        onclick="guardarRecompensa()"
                        style="background-color: var(--pp-honey); color: white; font-weight: 600; border: none; padding: 0.7rem 1.5rem; border-radius: 8px;">
                    Confirmar
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script>
// Modal de Recompensa
function abrirModalRecompensa() {
    document.getElementById('modalRecompensa').classList.add('show');
}

function cerrarModalRecompensa() {
    document.getElementById('modalRecompensa').classList.remove('show');
}

function guardarRecompensa() {
    const monto = parseFloat(document.getElementById('montoRecompensa').value) || 0;
    document.getElementById('recompensa').value = monto;
    
    if (monto > 0) {
        document.getElementById('recompensaDisplay').textContent = '$' + monto.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
        document.getElementById('recompensaActual').style.display = 'block';
        document.getElementById('btnRecompensaTexto').textContent = 'Modificar Recompensa';
        document.getElementById('btnAbrirRecompensa').style.backgroundColor = 'var(--pp-sage)';
    } else {
        document.getElementById('recompensaActual').style.display = 'none';
        document.getElementById('btnRecompensaTexto').textContent = 'Ofrecer Recompensa (Opcional)';
        document.getElementById('btnAbrirRecompensa').style.backgroundColor = 'var(--pp-honey)';
    }
    
    cerrarModalRecompensa();
}

// Event listener para abrir modal
document.getElementById('btnAbrirRecompensa').addEventListener('click', abrirModalRecompensa);

// Cerrar modal al hacer clic fuera
window.addEventListener('click', function(event) {
    const modal = document.getElementById('modalRecompensa');
    if (event.target === modal) {
        cerrarModalRecompensa();
    }
});
</script>

{{-- Google Maps Script --}}
<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_API_KEY&callback=initMap&libraries=places" async defer></script>

<script>
let map;
let marker;
let geocoder;

// Inicializar mapa
function initMap() {
    // Ubicación por defecto (Ciudad de México)
    const defaultLocation = { lat: 19.4326, lng: -99.1332 };
    
    // Crear geocoder para búsqueda de direcciones
    geocoder = new google.maps.Geocoder();
    
    // Crear mapa centrado en ubicación por defecto
    map = new google.maps.Map(document.getElementById('map'), {
        zoom: 13,
        center: defaultLocation,
        mapTypeControl: true,
        streetViewControl: false,
        fullscreenControl: true,
        styles: [
            {
                featureType: 'poi',
                elementType: 'labels',
                stylers: [{ visibility: 'on' }]
            }
        ]
    });
    
    // Crear marcador arrastrable
    marker = new google.maps.Marker({
        map: map,
        draggable: true,
        animation: google.maps.Animation.DROP,
        icon: {
            url: 'http://maps.google.com/mapfiles/ms/icons/red-dot.png'
        }
    });
    
    // Evento: clic en el mapa para colocar marcador
    map.addListener('click', function(event) {
        placeMarker(event.latLng);
    });
    
    // Evento: arrastrar marcador
    marker.addListener('dragend', function(event) {
        updateCoordinates(event.latLng);
    });
    
    // Intentar obtener ubicación automáticamente al cargar
    tryGeolocation();
}

// Colocar marcador en ubicación
function placeMarker(location) {
    marker.setPosition(location);
    marker.setVisible(true);
    map.panTo(location);
    updateCoordinates(location);
}

// Actualizar coordenadas en campos ocultos y display
function updateCoordinates(location) {
    const lat = location.lat();
    const lng = location.lng();
    
    document.getElementById('latitud').value = lat;
    document.getElementById('longitud').value = lng;
    document.getElementById('latDisplay').textContent = lat.toFixed(7);
    document.getElementById('lonDisplay').textContent = lng.toFixed(7);
    document.getElementById('coordenadasDisplay').style.display = 'block';
}

// Intentar obtener geolocalización automáticamente
function tryGeolocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                const userLocation = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };
                map.setCenter(userLocation);
                map.setZoom(15);
            },
            function() {
                // Silenciosamente fallar si el usuario no da permisos
                console.log('Geolocalización no disponible');
            }
        );
    }
}

// Botón: Obtener ubicación actual
document.getElementById('obtenerUbicacion').addEventListener('click', function() {
    if (navigator.geolocation) {
        this.disabled = true;
        this.innerHTML = '⏳ Obteniendo ubicación...';
        
        navigator.geolocation.getCurrentPosition(
            (position) => {
                const userLocation = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };
                
                map.setCenter(userLocation);
                map.setZoom(17);
                placeMarker(userLocation);
                
                this.disabled = false;
                this.innerHTML = 'Ubicación Obtenida';
                this.style.backgroundColor = 'var(--pp-sage)';
                
                setTimeout(() => {
                    this.innerHTML = 'Obtener Mi Ubicación Actual';
                }, 2000);
            },
            (error) => {
                this.disabled = false;
                this.innerHTML = 'Error al obtener ubicación';
                this.style.backgroundColor = 'var(--pp-terracotta)';
                
                let errorMsg = 'No se pudo obtener la ubicación.';
                if (error.code === error.PERMISSION_DENIED) {
                    errorMsg = 'Debes permitir el acceso a tu ubicación.';
                }
                
                alert(errorMsg + ' Por favor, haz clic en el mapa para seleccionar la ubicación manualmente.');
                
                setTimeout(() => {
                    this.innerHTML = 'Obtener Mi Ubicación Actual';
                    this.style.backgroundColor = 'var(--pp-sage)';
                }, 3000);
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            }
        );
    } else {
        alert('Tu navegador no soporta geolocalización. Por favor, haz clic en el mapa para seleccionar la ubicación.');
    }
});

// Validación antes de enviar formulario
document.querySelector('form').addEventListener('submit', function(e) {
    const lat = document.getElementById('latitud').value;
    const lng = document.getElementById('longitud').value;
    
    if (!lat || !lng) {
        e.preventDefault();
        alert('⚠️ Debes seleccionar la ubicación exacta en el mapa antes de continuar.');
        document.getElementById('map').scrollIntoView({ behavior: 'smooth' });
        return false;
    }
});
</script>
@endsection

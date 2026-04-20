@extends('layouts.app')

@section('title', 'Mascotas Perdidas - Mapa de Reportes')

@section('content')
<div class="container-fluid px-0">
    <div class="row g-0">
        <!-- Sidebar con lista de mascotas -->
        <div class="col-lg-3 col-md-4 bg-light" style="height: calc(100vh - 56px); overflow-y: auto;">
            <div class="p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">
                        <i class="bi bi-map-marker-alt text-danger"></i>
                        Mascotas Perdidas
                    </h4>
                    <span class="badge bg-danger rounded-pill">{{ $totalMascotas }}</span>
                </div>

                <div class="mb-3">
                    <input type="text" id="searchInput" class="form-control" placeholder="Buscar por nombre, raza o especie...">
                </div>

                <div class="mb-3">
                    <select id="especieFilter" class="form-select">
                        <option value="">Todas las especies</option>
                        <option value="perro">Perros</option>
                        <option value="gato">Gatos</option>
                        <option value="ave">Aves</option>
                        <option value="roedor">Roedores</option>
                        <option value="otro">Otros</option>
                    </select>
                </div>

                <div id="mascotasList">
                    @forelse($marcadores as $mascota)
                        <div class="card mb-3 mascota-card"
                             data-id="{{ $mascota['id'] }}"
                             data-nombre="{{ strtolower($mascota['nombre']) }}"
                             data-especie="{{ $mascota['especie'] }}"
                             data-raza="{{ strtolower($mascota['raza']) }}">
                            <div class="row g-0">
                                <div class="col-4">
                                    @if($mascota['foto_url'])
                                        <img src="{{ $mascota['foto_url'] }}"
                                             class="img-fluid rounded-start"
                                             style="height: 100px; object-fit: cover;"
                                             alt="{{ $mascota['nombre'] }}">
                                    @else
                                        <div class="bg-secondary d-flex align-items-center justify-content-center"
                                             style="height: 100px;">
                                            <i class="bi bi-camera text-white fs-1"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-8">
                                    <div class="card-body p-2">
                                        <h6 class="card-title mb-1">
                                            {{ $mascota['nombre'] }}
                                            @if($mascota['recompensa'])
                                                <span class="badge bg-warning text-dark">$$</span>
                                            @endif
                                        </h6>
                                        <p class="card-text small mb-1">
                                            {{ ucfirst($mascota['especie']) }} • {{ $mascota['raza'] }}
                                        </p>
                                        <p class="card-text small text-muted mb-0">
                                            <i class="bi bi-calendar"></i> {{ $mascota['fecha_extravio'] }}
                                        </p>
                                        <button class="btn btn-sm btn-outline-primary mt-2"
                                                onclick="focusMarker({{ $mascota['id'] }})">
                                            <i class="bi bi-geo-alt"></i> Ver en mapa
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> No hay mascotas reportadas como perdidas.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Mapa -->
        <div class="col-lg-9 col-md-8">
            <div id="mapContainer" style="height: calc(100vh - 56px); width: 100%;"></div>
        </div>
    </div>
</div>

<!-- Modal de previsualización de mascota -->
<div class="modal fade" id="mascotaModal" tabindex="-1" aria-labelledby="mascotaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #2c1810, #4a2c1a); color: white;">
                <h5 class="modal-title" id="mascotaModalLabel">
                    <i class="bi bi-paw"></i>
                    <span id="modalNombreMascota"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- Foto -->
                    <div class="col-md-5 text-center mb-3">
                        <img id="modalFoto" src="" class="img-fluid rounded shadow" style="max-height: 250px; width: 100%; object-fit: cover;" alt="Foto de la mascota">
                    </div>

                    <!-- Información básica -->
                    <div class="col-md-7">
                        <div class="row">
                            <div class="col-6 mb-2">
                                <small class="text-muted">Especie</small>
                                <p class="fw-bold mb-0" id="modalEspecie"></p>
                            </div>
                            <div class="col-6 mb-2">
                                <small class="text-muted">Raza</small>
                                <p class="fw-bold mb-0" id="modalRaza"></p>
                            </div>
                            <div class="col-6 mb-2">
                                <small class="text-muted">Color</small>
                                <p class="fw-bold mb-0" id="modalColor"></p>
                            </div>
                            <div class="col-6 mb-2">
                                <small class="text-muted">Sexo</small>
                                <p class="fw-bold mb-0" id="modalSexo"></p>
                            </div>
                            <div class="col-12 mb-2">
                                <small class="text-muted">Fecha de extravío</small>
                                <p class="fw-bold mb-0" id="modalFecha"></p>
                            </div>
                            <div class="col-12 mb-2">
                                <small class="text-muted">Recompensa</small>
                                <p class="fw-bold mb-0" id="modalRecompensa"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Descripción -->
                <div class="mb-3">
                    <small class="text-muted">Descripción del extravío</small>
                    <p id="modalDescripcion" class="bg-light p-2 rounded"></p>
                </div>

                <!-- Contacto -->
                <div class="alert alert-info mb-0">
                    <i class="bi bi-telephone"></i> <strong>Contacto:</strong>
                    <div id="modalContacto"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Cerrar
                </button>
                <button type="button" class="btn btn-success" onclick="window.abrirGoogleMaps()">
                    <i class="bi bi-map"></i> Ver ubicación
                </button>
                <button type="button" class="btn btn-primary" onclick="window.irADetallesCompletos()">
                    <i class="bi bi-eye"></i> Ver detalles completos
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Configuración del contexto del mapa
window.MAP_CONTEXT = 'reportes-mapa';
window.GOOGLE_MAPS_API_KEY = '{{ env('GOOGLE_MAPS_API_KEY') }}';

// Datos de marcadores
const marcadoresData = @json($marcadores);
let map;
let markers = [];
let currentInfoWindow = null;
let currentMascotaId = null;
let currentMascotaLat = null;
let currentMascotaLng = null;

// ============================================
// FUNCIONES GLOBALES PARA EL MODAL
// ============================================

// Función para abrir modal con previsualización
window.abrirModalPrevisualizacion = function(mascotaId) {
    console.log('abrirModalPrevisualizacion llamado con ID:', mascotaId);

    const mascota = marcadoresData.find(m => m.id === mascotaId);
    console.log('Mascota encontrada:', mascota);

    if (!mascota) {
        console.error('Mascota no encontrada con ID:', mascotaId);
        alert('No se pudieron cargar los detalles de la mascota');
        return;
    }

    // Guardar datos para redirección
    currentMascotaId = mascota.id;
    currentMascotaLat = mascota.latitud;
    currentMascotaLng = mascota.longitud;

    // Llenar modal con los datos
    const modalNombre = document.getElementById('modalNombreMascota');
    const modalFoto = document.getElementById('modalFoto');
    const modalEspecie = document.getElementById('modalEspecie');
    const modalRaza = document.getElementById('modalRaza');
    const modalColor = document.getElementById('modalColor');
    const modalSexo = document.getElementById('modalSexo');
    const modalFecha = document.getElementById('modalFecha');
    const modalRecompensa = document.getElementById('modalRecompensa');
    const modalDescripcion = document.getElementById('modalDescripcion');
    const modalContacto = document.getElementById('modalContacto');

    if (modalNombre) modalNombre.textContent = mascota.nombre;
    if (modalFoto) modalFoto.src = mascota.foto_url || 'https://via.placeholder.com/300x250?text=Sin+Foto';
    if (modalEspecie) modalEspecie.textContent = mascota.especie || 'No especificada';
    if (modalRaza) modalRaza.textContent = mascota.raza || 'No especificada';
    if (modalColor) modalColor.textContent = mascota.color || 'No especificado';
    if (modalSexo) modalSexo.textContent = mascota.sexo || 'No especificado';
    if (modalFecha) modalFecha.textContent = mascota.fecha_extravio || 'No especificada';
    if (modalRecompensa) {
        modalRecompensa.innerHTML = mascota.recompensa
            ? `<span class="text-success">💰 $${(mascota.monto_recompensa || 0).toLocaleString()} (Ofertado)</span>`
            : '<span class="text-muted">No se ofrece recompensa</span>';
    }
    if (modalDescripcion) modalDescripcion.textContent = mascota.descripcion || 'Sin descripción adicional';
    if (modalContacto) {
        modalContacto.innerHTML = `
            <strong>${mascota.contacto_nombre || 'No especificado'}</strong><br>
            📧 ${mascota.contacto_correo || 'No especificado'}
        `;
    }

    // Mostrar modal usando Bootstrap
    const modalElement = document.getElementById('mascotaModal');
    if (modalElement) {
        const modal = new bootstrap.Modal(modalElement);
        modal.show();
        console.log('Modal abierto correctamente');
    } else {
        console.error('Modal no encontrado en el DOM');
    }
}

// Función para ir a detalles completos (redirige a la vista show)
window.irADetallesCompletos = function() {
    console.log('irADetallesCompletos llamado, ID:', currentMascotaId);
    if (currentMascotaId) {
        window.location.href = `/mascotas/${currentMascotaId}`;
    } else {
        console.error('No hay mascota seleccionada');
    }
}

// Función para abrir Google Maps
window.abrirGoogleMaps = function() {
    console.log('abrirGoogleMaps llamado');
    if (currentMascotaLat && currentMascotaLng) {
        const url = `https://www.google.com/maps/search/?api=1&query=${currentMascotaLat},${currentMascotaLng}`;
        window.open(url, '_blank');
    } else {
        console.error('No hay coordenadas disponibles');
        alert('No hay ubicación disponible para esta mascota');
    }
}

// ============================================
// FUNCIONES DEL MAPA
// ============================================

// Función para inicializar el mapa
function initMapaReportes() {
    console.log('Inicializando mapa...');
    const defaultCenter = { lat: 25.6866, lng: -100.3161 };

    map = new google.maps.Map(document.getElementById('mapContainer'), {
        zoom: 12,
        center: defaultCenter,
        mapTypeId: 'roadmap',
        styles: [
            {
                featureType: 'poi',
                elementType: 'labels',
                stylers: [{ visibility: 'off' }]
            }
        ]
    });

    agregarMarcadores();
    ajustarZoomAMarcadores();
    console.log('Mapa inicializado correctamente');
}

// Agregar todos los marcadores al mapa
function agregarMarcadores() {
    console.log('Agregando marcadores, total:', marcadoresData.length);

    marcadoresData.forEach(mascota => {
        const position = {
            lat: parseFloat(mascota.latitud),
            lng: parseFloat(mascota.longitud)
        };

        let iconUrl = getIconForSpecies(mascota.especie);

        const marker = new google.maps.Marker({
            position: position,
            map: map,
            title: mascota.nombre,
            animation: google.maps.Animation.DROP,
            icon: {
                url: iconUrl,
                scaledSize: new google.maps.Size(40, 40),
                origin: new google.maps.Point(0, 0),
                anchor: new google.maps.Point(20, 40)
            }
        });

        // Info window con botón para vista rápida
        const fotoHtml = mascota.foto_url
            ? `<img src="${mascota.foto_url}" class="img-fluid rounded mb-2" style="max-height: 80px; width: 100%; object-fit: cover;">`
            : '<div class="bg-secondary text-white text-center p-2 mb-2 rounded">Sin foto</div>';

        const recompensaHtml = mascota.recompensa
            ? `<span class="badge bg-warning text-dark mb-2">💰 $${mascota.monto_recompensa || 0}</span>`
            : '';

        const infoContent = `
            <div class="p-2" style="min-width: 220px;">
                ${fotoHtml}
                <h6 class="mb-1">${mascota.nombre}</h6>
                <p class="small text-muted mb-1">${mascota.especie} • ${mascota.raza}</p>
                <p class="small mb-1">${mascota.color}</p>
                ${recompensaHtml}
                <hr class="my-2">
                <p class="small mb-2">Perdido: ${mascota.fecha_extravio}</p>
            </div>
        `;

        const infoWindow = new google.maps.InfoWindow({
            content: infoContent,
            maxWidth: 300
        });

        marker.addListener('click', () => {
            if (currentInfoWindow) {
                currentInfoWindow.close();
            }
            infoWindow.open(map, marker);
            currentInfoWindow = infoWindow;
        });

        markers.push({
            marker: marker,
            infoWindow: infoWindow,
            data: mascota
        });
    });

    console.log('Marcadores agregados:', markers.length);
}

// Obtener ícono según la especie
function getIconForSpecies(especie) {
    const icons = {
        'perro': 'https://maps.google.com/mapfiles/ms/icons/red-dot.png',
        'gato': 'https://maps.google.com/mapfiles/ms/icons/orange-dot.png',
        'ave': 'https://maps.google.com/mapfiles/ms/icons/blue-dot.png',
        'roedor': 'https://maps.google.com/mapfiles/ms/icons/green-dot.png',
        'otro': 'https://maps.google.com/mapfiles/ms/icons/purple-dot.png'
    };
    return icons[especie?.toLowerCase()] || icons['otro'];
}

// Ajustar zoom para mostrar todos los marcadores
function ajustarZoomAMarcadores() {
    if (markers.length === 0) return;

    const bounds = new google.maps.LatLngBounds();
    markers.forEach(item => {
        bounds.extend(item.marker.getPosition());
    });
    map.fitBounds(bounds);

    const listener = google.maps.event.addListener(map, 'idle', function() {
        if (map.getZoom() > 15) {
            map.setZoom(15);
        }
        google.maps.event.removeListener(listener);
    });
}

// Enfocar un marcador específico
window.focusMarker = function(mascotaId) {
    const markerItem = markers.find(m => m.data.id === mascotaId);
    if (markerItem) {
        map.setZoom(16);
        map.setCenter(markerItem.marker.getPosition());

        if (currentInfoWindow) {
            currentInfoWindow.close();
        }
        markerItem.infoWindow.open(map, markerItem.marker);
        currentInfoWindow = markerItem.infoWindow;

        markerItem.marker.setAnimation(google.maps.Animation.BOUNCE);
        setTimeout(() => markerItem.marker.setAnimation(null), 1000);
    }
}

// ============================================
// FUNCIONES DE FILTRO
// ============================================

function filtrarMascotas() {
    const searchTerm = document.getElementById('searchInput')?.value.toLowerCase() || '';
    const especieFilter = document.getElementById('especieFilter')?.value || '';

    const cards = document.querySelectorAll('.mascota-card');

    cards.forEach(card => {
        const nombre = card.dataset.nombre || '';
        const especie = card.dataset.especie || '';
        const raza = card.dataset.raza || '';

        const matchesSearch = nombre.includes(searchTerm) || raza.includes(searchTerm);
        const matchesEspecie = !especieFilter || especie === especieFilter;

        if (matchesSearch && matchesEspecie) {
            card.style.display = '';
            const mascotaId = parseInt(card.dataset.id);
            const markerItem = markers.find(m => m.data.id === mascotaId);
            if (markerItem) {
                markerItem.marker.setVisible(true);
            }
        } else {
            card.style.display = 'none';
            const mascotaId = parseInt(card.dataset.id);
            const markerItem = markers.find(m => m.data.id === mascotaId);
            if (markerItem) {
                markerItem.marker.setVisible(false);
            }
        }
    });

    const visibleMarkers = markers.filter(m => m.marker.getVisible());
    if (visibleMarkers.length > 0) {
        const bounds = new google.maps.LatLngBounds();
        visibleMarkers.forEach(item => {
            bounds.extend(item.marker.getPosition());
        });
        map.fitBounds(bounds);
    }
}

// ============================================
// INICIALIZACIÓN
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM cargado, configurando event listeners');

    const searchInput = document.getElementById('searchInput');
    const especieFilter = document.getElementById('especieFilter');

    if (searchInput) {
        searchInput.addEventListener('input', filtrarMascotas);
    }
    if (especieFilter) {
        especieFilter.addEventListener('change', filtrarMascotas);
    }

    // Cargar Google Maps
    console.log('Cargando Google Maps...');
    const script = document.createElement('script');
    script.src = `https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&libraries=places`;
    script.async = true;
    script.onload = () => {
        console.log('Google Maps cargado correctamente');
        initMapaReportes();
    };
    script.onerror = () => {
        console.error('Error cargando Google Maps');
        document.getElementById('mapContainer').innerHTML = '<div class="alert alert-danger m-3">Error al cargar el mapa. Por favor, recarga la página.</div>';
    };
    document.head.appendChild(script);
});
</script>
@endpush
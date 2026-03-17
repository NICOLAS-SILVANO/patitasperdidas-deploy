{{-- Scripts de Leaflet Maps --}}
<!-- Leaflet JavaScript -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" 
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" 
        crossorigin=""></script>

<script>
let map;
let marker;
let direccionInput;
let metodoInput;
let precisionInput;
let direccionDisplay;
let metodoBadge;
let precisionDisplay;
let mapElement;
const MAP_ELEMENT_ID = 'mapaReporte';

// Inicializar mapa con Leaflet
document.addEventListener('DOMContentLoaded', function() {
    mapElement = document.getElementById(MAP_ELEMENT_ID);
    if (! mapElement) {
        return;
    }

    direccionInput = document.getElementById('direccion_formateada');
    metodoInput = document.getElementById('metodo_ubicacion');
    precisionInput = document.getElementById('precision_metros');
    direccionDisplay = document.getElementById('direccionFormateadaTexto');
    metodoBadge = document.getElementById('metodoUbicacionBadge');
    precisionDisplay = document.getElementById('precisionUbicacionTexto');

    if (precisionDisplay && precisionInput?.value) {
        const precisionValue = parseFloat(precisionInput.value);
        if (! Number.isNaN(precisionValue)) {
            precisionDisplay.textContent = `Precisión estimada ±${precisionValue.toFixed(2)} m`;
        }
    }

    // Ubicación por defecto (Ciudad de México)
    const defaultLocation = [19.4326, -99.1332];
    
    // Crear mapa
    map = L.map(mapElement).setView(defaultLocation, 13);
    
    // Forzar recalculo del tamaño del mapa
    setTimeout(function() {
        map.invalidateSize();
    }, 100);
    
    // Añadir capa de OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19,
        minZoom: 3
    }).addTo(map);
    
    // Crear ícono personalizado para el marcador
    const customIcon = L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        shadowSize: [41, 41]
    });
    
    // Crear marcador arrastrable (inicialmente oculto)
    marker = L.marker(defaultLocation, {
        draggable: true,
        icon: customIcon
    });
    
    // Evento: clic en el mapa para colocar marcador
    map.on('click', function(e) {
        setMetodoUbicacion('manual');
        placeMarker(e.latlng);
    });
    
    // Evento: arrastrar marcador
    marker.on('dragend', function(e) {
        updateCoordinates(e.target.getLatLng());
    });
    
    // NO intentar geolocalización automática (los navegadores la bloquean)
    // El usuario debe hacer clic en el botón explícitamente
    const latInput = document.getElementById('latitud');
    const lngInput = document.getElementById('longitud');
    if (latInput?.value && lngInput?.value) {
        const latNum = parseFloat(latInput.value);
        const lngNum = parseFloat(lngInput.value);
        if (! Number.isNaN(latNum) && ! Number.isNaN(lngNum)) {
            placeMarker(L.latLng(latNum, lngNum));
        }
    }
});

// Colocar marcador en ubicación
function placeMarker(latlng, options = {}) {
    if (!map.hasLayer(marker)) {
        marker.addTo(map);
    }
    marker.setLatLng(latlng);
    map.panTo(latlng);
    updateCoordinates(latlng, options);
}

// Actualizar coordenadas en campos ocultos y display
function updateCoordinates(latlng, options = {}) {
    const lat = latlng.lat;
    const lng = latlng.lng;
    
    document.getElementById('latitud').value = lat;
    document.getElementById('longitud').value = lng;
    document.getElementById('latDisplay').textContent = lat.toFixed(7);
    document.getElementById('lonDisplay').textContent = lng.toFixed(7);
    document.getElementById('coordenadasDisplay').style.display = 'block';
    
    // Actualizar status visual
    const statusDiv = document.getElementById('ubicacionStatus');
    statusDiv.style.backgroundColor = '#e8f5e9';
    statusDiv.style.borderLeftColor = 'var(--pp-sage)';
    statusDiv.innerHTML = `
        <i class="bi bi-check-circle-fill text-success" aria-hidden="true"></i>
        <div>
            <strong style="color: var(--pp-sage);">Ubicación capturada correctamente</strong>
            <p style="margin: 0.5rem 0 0 0; font-size: 0.9rem; color: var(--pp-coffee-mid);">
                Lat: ${lat.toFixed(6)}, Lng: ${lng.toFixed(6)}
            </p>
        </div>
    `;

    if (! options.skipReverse) {
        reverseGeocode(lat, lng);
    }
}

function reverseGeocode(lat, lng) {
    if (! direccionInput) {
        return;
    }

    direccionInput.value = '';
    if (direccionDisplay) {
        direccionDisplay.textContent = 'Obteniendo dirección precisa…';
    }

    const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}&zoom=18&addressdetails=0&accept-language=es`;
    fetch(url, {
        headers: {
            'Accept-Language': 'es'
        }
    })
        .then(response => response.json())
        .then(data => {
            const address = data.display_name || '';
            direccionInput.value = address;
            if (direccionDisplay) {
                direccionDisplay.textContent = address || 'Sin dirección referenciada';
            }
        })
        .catch(() => {
            if (direccionDisplay) {
                direccionDisplay.textContent = 'No se pudo obtener la dirección automática';
            }
        });
}

function setMetodoUbicacion(source, accuracy = null) {
    if (metodoInput) {
        metodoInput.value = source;
    }
    if (precisionInput) {
        precisionInput.value = accuracy ? accuracy.toFixed(2) : '';
    }

    if (metodoBadge) {
        const textos = {
            gps: 'GPS del dispositivo',
            manual: 'Marcador manual'
        };
        metodoBadge.textContent = textos[source] || 'Sin definir';
        metodoBadge.className = source === 'gps'
            ? 'badge bg-success-subtle text-success-emphasis'
            : 'badge bg-secondary-subtle text-secondary-emphasis';
    }

    if (precisionDisplay) {
        if (source === 'gps' && accuracy) {
            precisionDisplay.textContent = `Precisión estimada ±${accuracy.toFixed(2)} m`;
        } else if (source === 'gps' && !accuracy) {
            precisionDisplay.textContent = 'Precisión estimada por GPS';
        } else {
            precisionDisplay.textContent = 'Precisión manual: mueve el marcador hasta el punto exacto.';
        }
    }
}

function renderBotonUbicacion(boton, { icon = null, text = '', spinner = false }) {
    if (!boton) {
        return;
    }

    let iconMarkup = '';
    if (spinner) {
        iconMarkup = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
    } else if (icon) {
        iconMarkup = `<i class="bi ${icon}" aria-hidden="true"></i>`;
    }

    boton.innerHTML = `${iconMarkup}<span>${text}</span>`;
}

// Botón: Obtener ubicación actual
document.addEventListener('DOMContentLoaded', function() {
    const botonUbicacion = document.getElementById('obtenerUbicacion');
    if (! botonUbicacion) {
        return;
    }

    botonUbicacion.addEventListener('click', function() {
        if (navigator.geolocation) {
            this.disabled = true;
            renderBotonUbicacion(this, { spinner: true, text: 'Obteniendo ubicación...' });
            
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const userLocation = [position.coords.latitude, position.coords.longitude];
                    const accuracy = position.coords.accuracy; // Precisión en metros
                    setMetodoUbicacion('gps', accuracy);
                    
                    map.setView(userLocation, 17);
                    placeMarker(L.latLng(userLocation[0], userLocation[1]));
                    
                    this.disabled = false;
                    
                    // Mostrar feedback según la precisión
                    if (accuracy <= 50) {
                        renderBotonUbicacion(this, { icon: 'bi-check-circle-fill', text: 'Ubicación precisa obtenida' });
                        this.style.backgroundColor = 'var(--pp-sage)';
                    } else if (accuracy <= 200) {
                        renderBotonUbicacion(this, { icon: 'bi-geo-alt-fill', text: 'Ubicación obtenida (±' + Math.round(accuracy) + 'm)' });
                        this.style.backgroundColor = 'var(--pp-honey)';
                    } else {
                        renderBotonUbicacion(this, { icon: 'bi-exclamation-triangle-fill', text: 'Ubicación aproximada (±' + Math.round(accuracy) + 'm)' });
                        this.style.backgroundColor = 'var(--pp-caramel)';
                    }
                    
                    setTimeout(() => {
                        renderBotonUbicacion(this, { icon: 'bi-crosshair', text: 'Obtener Mi Ubicación Actual' });
                        this.style.backgroundColor = 'var(--pp-sage)';
                    }, 4000);
                },
                (error) => {
                    this.disabled = false;
                    renderBotonUbicacion(this, { icon: 'bi-x-circle-fill', text: 'Error al obtener ubicación' });
                    this.style.backgroundColor = 'var(--pp-terracotta)';
                    
                    let errorMsg = 'No se pudo obtener la ubicación.';
                    if (error.code === error.PERMISSION_DENIED) {
                        errorMsg = 'Debes permitir el acceso a tu ubicación en tu navegador.';
                    } else if (error.code === error.TIMEOUT) {
                        errorMsg = 'La solicitud de ubicación tardó demasiado. Verifica tu conexión GPS/WiFi.';
                    } else if (error.code === error.POSITION_UNAVAILABLE) {
                        errorMsg = 'No se pudo determinar tu ubicación. Verifica que el GPS esté activado.';
                    }
                    
                    alert(errorMsg + '\n\nPuedes hacer clic directamente en el mapa para seleccionar la ubicación manualmente.');
                    
                    setTimeout(() => {
                        renderBotonUbicacion(this, { icon: 'bi-crosshair', text: 'Obtener Mi Ubicación Actual' });
                        this.style.backgroundColor = 'var(--pp-sage)';
                    }, 4000);
                },
                {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 0
                }
            );
        } else {
            alert('Tu navegador no soporta geolocalización. Por favor, haz clic en el mapa para seleccionar la ubicación.');
        }
    });
});

// Validación antes de enviar formulario
document.addEventListener('DOMContentLoaded', function() {
    const formulario = document.getElementById('formReportePerdida');
    if (! formulario) {
        return;
    }

    formulario.addEventListener('submit', function(e) {
        const lat = document.getElementById('latitud').value;
        const lng = document.getElementById('longitud').value;
        
        if (!lat || !lng) {
            e.preventDefault();
            alert('Debes seleccionar la ubicación exacta en el mapa antes de continuar.');
            const mapTarget = mapElement || document.getElementById(MAP_ELEMENT_ID);
            if (mapTarget) {
                mapTarget.scrollIntoView({ behavior: 'smooth' });
            }
            return false;
        }
    });
});
</script>

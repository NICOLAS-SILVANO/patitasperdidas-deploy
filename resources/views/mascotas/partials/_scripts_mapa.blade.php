{{-- Scripts de Leaflet Maps --}}
<!-- Leaflet JavaScript -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" 
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" 
        crossorigin=""></script>

<script>
let map;
let marker;

// Inicializar mapa con Leaflet
document.addEventListener('DOMContentLoaded', function() {
    // Ubicación por defecto (Ciudad de México)
    const defaultLocation = [19.4326, -99.1332];
    
    // Crear mapa
    map = L.map('map').setView(defaultLocation, 13);
    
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
        placeMarker(e.latlng);
    });
    
    // Evento: arrastrar marcador
    marker.on('dragend', function(e) {
        updateCoordinates(e.target.getLatLng());
    });
    
    // Intentar obtener ubicación automáticamente al cargar
    tryGeolocation();
});

// Colocar marcador en ubicación
function placeMarker(latlng) {
    if (!map.hasLayer(marker)) {
        marker.addTo(map);
    }
    marker.setLatLng(latlng);
    map.panTo(latlng);
    updateCoordinates(latlng);
}

// Actualizar coordenadas en campos ocultos y display
function updateCoordinates(latlng) {
    const lat = latlng.lat;
    const lng = latlng.lng;
    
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
                const userLocation = [position.coords.latitude, position.coords.longitude];
                map.setView(userLocation, 17);
                // Colocar marcador automáticamente con la ubicación inicial
                placeMarker(L.latLng(userLocation[0], userLocation[1]));
            },
            function() {
                console.log('Geolocalización no disponible automáticamente');
            },
            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            }
        );
    }
}

// Botón: Obtener ubicación actual
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('obtenerUbicacion').addEventListener('click', function() {
        if (navigator.geolocation) {
            this.disabled = true;
            this.innerHTML = '⏳ Obteniendo ubicación...';
            
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const userLocation = [position.coords.latitude, position.coords.longitude];
                    const accuracy = position.coords.accuracy; // Precisión en metros
                    
                    map.setView(userLocation, 17);
                    placeMarker(L.latLng(userLocation[0], userLocation[1]));
                    
                    this.disabled = false;
                    
                    // Mostrar feedback según la precisión
                    if (accuracy <= 50) {
                        this.innerHTML = '✅ Ubicación Precisa Obtenida';
                        this.style.backgroundColor = 'var(--pp-sage)';
                    } else if (accuracy <= 200) {
                        this.innerHTML = '📍 Ubicación Obtenida (±' + Math.round(accuracy) + 'm)';
                        this.style.backgroundColor = 'var(--pp-honey)';
                    } else {
                        this.innerHTML = '⚠️ Ubicación Aproximada (±' + Math.round(accuracy) + 'm)';
                        this.style.backgroundColor = 'var(--pp-caramel)';
                    }
                    
                    setTimeout(() => {
                        this.innerHTML = 'Obtener Mi Ubicación Actual';
                        this.style.backgroundColor = 'var(--pp-sage)';
                    }, 4000);
                },
                (error) => {
                    this.disabled = false;
                    this.innerHTML = '⚠️ Error al obtener ubicación';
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
                        this.innerHTML = 'Obtener Mi Ubicación Actual';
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
});
</script>

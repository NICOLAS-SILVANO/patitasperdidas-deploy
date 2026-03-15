/**
 * comercial-map.js - VERSIÓN ROBUSTA
 * Mapa interactivo para formulario de perfil comercial
 * Flujo: Click en mapa → guardar coords → llenar campos
 */

let map;
let marker;
let geocoder;
let autocompleteService;

// ── Cargar Google Maps API
function loadGoogleMapsAPI() {
    return new Promise((resolve, reject) => {
        if (window.google && window.google.maps) {
            resolve();
            return;
        }

        const apiKey = getGoogleMapsApiKey();
        if (!apiKey) {
            console.error('API Key no encontrada');
            reject(new Error('API Key missing'));
            return;
        }

        const script = document.createElement('script');
        script.src = `https://maps.googleapis.com/maps/api/js?key=${apiKey}&libraries=geocoding,places`;
        script.async = true;
        script.onload = () => {
            console.log('✓ Google Maps API cargado exitosamente');
            resolve();
        };
        script.onerror = (error) => {
            console.error('Error cargando Google Maps:', error);
            reject(error);
        };
        document.head.appendChild(script);
    });
}

// ── Obtener API Key desde window global
function getGoogleMapsApiKey() {
    const key = window.GOOGLE_MAPS_API_KEY;
    if (!key) {
        console.error('API Key no configurada en window.GOOGLE_MAPS_API_KEY');
        return '';
    }
    return key;
}

// ── Inicializar mapa
function initMap() {
    const defaultCenter = { lat: 25.6866, lng: -100.3161 }; // Monterrey

    map = new google.maps.Map(document.getElementById('mapContainer'), {
        zoom: 15,
        center: defaultCenter,
        mapTypeId: 'roadmap',
    });

    marker = new google.maps.Marker({
        position: defaultCenter,
        map: map,
        draggable: true,
    });

    geocoder = new google.maps.Geocoder();

    // Event listeners
    marker.addListener('dragend', onMarkerDragEnd);
    map.addListener('click', onMapClick);

    // Cargar coordenadas existentes
    loadExistingCoordinates();

    console.log('✓ Mapa inicializado correctamente');
}

// ── Cargar coordenadas existentes
function loadExistingCoordinates() {
    const lat = document.getElementById('latitud')?.value;
    const lng = document.getElementById('longitud')?.value;

    if (lat && lng) {
        const position = { lat: parseFloat(lat), lng: parseFloat(lng) };
        marker.setPosition(position);
        map.setCenter(position);
        console.log('✓ Coordenadas existentes cargadas');
    }
}

// ── Cuando se arrastra el marcador
async function onMarkerDragEnd() {
    const position = marker.getPosition();
    map.setCenter(position);

    saveCoordinatesToForm(position);
    await processLocationClick();
}

// ── Cuando se hace click en el mapa
async function onMapClick(event) {
    const position = event.latLng;
    marker.setPosition(position);
    map.setCenter(position);

    saveCoordinatesToForm(position);
    await processLocationClick();

    // Efecto visual
    marker.setAnimation(google.maps.Animation.BOUNCE);
    setTimeout(() => marker.setAnimation(null), 750);
}

// ── Guardar coordenadas en inputs hidden
function saveCoordinatesToForm(position) {
    // Manejar tanto objetos de Google Maps como números simples
    let lat, lng;
    
    if (typeof position.lat === 'function') {
        // Es un objeto de Google Maps LatLng
        lat = position.lat().toFixed(6);
        lng = position.lng().toFixed(6);
    } else {
        // Son números simples
        lat = parseFloat(position.lat).toFixed(6);
        lng = parseFloat(position.lng).toFixed(6);
    }
    
    document.getElementById('latitud').value = lat;
    document.getElementById('longitud').value = lng;
    document.getElementById('google_maps_url').value = 
        `https://www.google.com/maps/search/?api=1&query=${lat},${lng}`;
    
    console.log('📍 Coordenadas guardadas:', lat, lng);
}

// ── Procesar click del mapa (buscar dirección si campos están llenos)
async function processLocationClick() {
    const calle = document.getElementById('calle')?.value?.trim() || '';
    const colonia = document.getElementById('colonia')?.value?.trim() || '';
    const estado_rep = document.getElementById('estado_rep')?.value?.trim() || '';

    // Si TODOS los campos esenciales están llenos, validar en backend
    if (calle && colonia && estado_rep) {
        console.log('📨 Campos completos. Validando con backend...');
        await callBackendForLocation(calle, colonia, estado_rep);
    } else {
        // Si faltan campos, mostrar mensaje instructivo
        const missing = [];
        if (!calle) missing.push('calle');
        if (!colonia) missing.push('colonia');
        if (!estado_rep) missing.push('estado');

        showStatus('info', 
            `<i class="bi bi-info-circle"></i> 
            Completa: ${missing.join(', ')} para detectar automáticamente<br>
            <small class="text-muted">O las coordenadas ya quedan guardadas</small>`
        );
    }
}

// ── Llamar backend para validar y parsear dirección
async function callBackendForLocation(calle, colonia, estado_rep) {
    showStatus('loading', '<i class="bi bi-hourglass-split"></i> Validando ubicación...');

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const ajaxUrl = document.getElementById('btnObtenerUbicacion')?.dataset?.url;

    if (!ajaxUrl) {
        console.warn('URL AJAX no encontrada');
        return;
    }

    try {
        const response = await fetch(ajaxUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({
                calle: calle,
                colonia: colonia,
                estado_rep: estado_rep,
            }),
        });

        const data = await response.json();

        if (data.success) {
            // Backend confirmó: guardar en hidden fields
            document.getElementById('latitud').value = data.latitud.toFixed(6);
            document.getElementById('longitud').value = data.longitud.toFixed(6);
            document.getElementById('google_place_id').value = data.google_place_id || '';
            document.getElementById('google_maps_url').value = data.google_maps_url || '';

            // Actualizar mapa (convertir a objeto de Google Maps)
            const position = new google.maps.LatLng(data.latitud, data.longitud);
            marker.setPosition(position);
            map.setCenter(position);
            marker.setAnimation(google.maps.Animation.BOUNCE);
            setTimeout(() => marker.setAnimation(null), 750);

            // Mostrar éxito con dirección formateada
            showStatus('success', 
                `<i class="bi bi-check-circle"></i> ¡Ubicación verificada!<br>
                <small class="text-muted">${data.formatted_address}</small>`
            );
            console.log('✓ Ubicación validada por backend');
        } else {
            showStatus('error', 
                `<i class="bi bi-geo-slash"></i> ${data.message || 'Ubicación no encontrada'}`
            );
            console.warn('Backend rechazó ubicación:', data.message);
        }
    } catch (error) {
        console.error('Error en AJAX:', error);
        showStatus('error', 
            '<i class="bi bi-exclamation-circle"></i> Error al validar ubicación'
        );
    }
}

// ── Cuando se hace click en "Obtener Ubicación" (intenta GPS, luego IP Geolocation)
async function obtenerUbicacionDelUsuario() {
    console.log('Intentando obtener tu ubicación real...');
    showStatus('loading', 
        '<i class="bi bi-hourglass-split"></i> Detectando tu ubicación...<br>' +
        '<small>Es posible que el navegador te pida permiso para acceder a tu ubicación.<br>' +
        'Selecciona "Permitir mientras estés en este sitio" para obtener mayor precisión</small>'
    );

    // PASO 1: Intentar Geolocation API (GPS)
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            async (position) => {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                const accuracy = position.coords.accuracy;
                console.log('✓ GPS capturado:', lat, lng, '(precisión: ' + accuracy.toFixed(0) + 'm)');
                await procesarUbicacionCapturada(lat, lng);
            },
            (error) => {
                console.warn('GPS bloqueado o rechazado:', error.message);
                showStatus('info', 
                    '<i class="bi bi-info-circle"></i> GPS no disponible. Usando ubicación aproximada por IP...'
                );
                // PASO 2: Si falla, intentar IP Geolocation
                usarIPGeolocation();
            },
            { enableHighAccuracy: true, timeout: 8000, maximumAge: 0 }
        );
    } else {
        console.warn('⚠️ Geolocation no soportado');
        usarIPGeolocation();
    }
}

// ── Usar IP Geolocation como alternativa
async function usarIPGeolocation() {
    console.log('Usando IP Geolocation...');
    try {
        const response = await fetch('https://ipapi.co/json/');
        const data = await response.json();
        
        if (data.latitude && data.longitude) {
            const city = data.city || data.region_code || '';
            console.log('✓ IP ubicación:', data.latitude, data.longitude, city);
            showStatus('info', 
                `<i class="bi bi-info-circle"></i> Ubicación detectada por IP: ${city}<br>
                <small>Esta es una ubicación aproximada. Para mayor precisión, autoriza el acceso a GPS</small>`
            );
            await procesarUbicacionCapturada(parseFloat(data.latitude), parseFloat(data.longitude));
        } else {
            throw new Error('No coordinates in response');
        }
    } catch (error) {
        console.error('IP Geolocation falló:', error.message);
        fallcarAlMapa();
    }
}

// ── Si todo falla, pedir que use el mapa
function fallcarAlMapa() {
    showStatus('error', 
        '<i class="bi bi-exclamation-circle"></i> <strong>No se pudo detectar tu ubicación automáticamente.</strong><br>' +
        'Por favor:<br>' +
        '<strong style="color: #d9534f;">1. Haz click en el mapa</strong> donde esté tu negocio, O<br>' +
        '<strong style="color: #d9534f;">2. Completa los campos manualmente</strong> (calle, colonia, ciudad, estado)<br>' +
        '<small class="text-muted">Luego haz click en "Obtener Ubicación" de nuevo</small>'
    );
}

// ── Procesar ubicación capturada
async function procesarUbicacionCapturada(lat, lng) {
    console.log('Procesando ubicación:', lat, lng);
    
    // Guardar coordenadas
    saveCoordinatesToForm({ lat: lat, lng: lng });

    // Posicionar marcador (convertir a objeto de Google Maps)
    const position = new google.maps.LatLng(lat, lng);
    marker.setPosition(position);
    map.setCenter(position);
    marker.setAnimation(google.maps.Animation.BOUNCE);
    setTimeout(() => marker.setAnimation(null), 750);

    // Hacer reverse geocoding
    await reverseGeocodeLocation(position);
}

// ── Reverse geocoding
async function reverseGeocodeLocation(location) {
    return new Promise((resolve) => {
        console.log('🔍 Reverse geocoding:', location);
        
        geocoder.geocode({ location: location }, (results, status) => {
            if (status === 'OK' && results.length > 0) {
                const result = results[0];
                const formatted = result.formatted_address;
                
                console.log('Dirección:', formatted);
                document.getElementById('google_place_id').value = result.place_id || '';
                
                // Extraer y rellenar componentes
                const components = parseAddressComponents(result.address_components);
                fillFormFields(components);
                
                showStatus('success', 
                    `<i class="bi bi-check-circle"></i> ¡Ubicación capturada!<br>
                    <small class="text-muted">${formatted}</small>`
                );
                console.log('✓ Ubicación procesada exitosamente');
            } else {
                console.warn('Reverse geocoding sin resultados:', status);
                // Obtener las coordenadas guardadas
                const lat = document.getElementById('latitud')?.value || '';
                const lng = document.getElementById('longitud')?.value || '';
                
                showStatus('warning', 
                    `<i class="bi bi-exclamation-triangle"></i> <strong>Ubicación guardada, pero detalles incompletos</strong><br>
                    <small>Coordenadas: ${lat}, ${lng}</small><br>
                    <small>Por favor completa manualmente: calle, colonia, ciudad y estado</small>`
                );
            }
            resolve();
        });
    });
}

// ── Parsear address_components de Google
function parseAddressComponents(addressComponents) {
    const components = {
        calle: '',
        colonia: '',
        estado: '',
    };

    if (!Array.isArray(addressComponents)) {
        console.warn('addressComponents no es un array');
        return components;
    }

    addressComponents.forEach((component) => {
        const types = component.types || [];
        const longName = component.long_name;
        const shortName = component.short_name;

        // Calle
        if (types.includes('street_number')) {
            components.calle = longName + (components.calle ? ' ' + components.calle : '');
        }
        if (types.includes('route')) {
            components.calle = (components.calle ? components.calle + ' ' : '') + longName;
        }

        // Colonia/Vecindario
        if (types.includes('neighborhood')) {
            components.colonia = longName;
        }
        if (types.includes('locality') && !components.colonia) {
            components.colonia = longName;
        }

        // Estado (administrative_area_level_1)
        if (types.includes('administrative_area_level_1')) {
            components.estado = shortName || longName;
        }
    });

    components.calle = components.calle.trim().replace(/\s+/g, ' ');
    console.log('📍 Components finales extraídos:', components);
    return components;
}

// ── Llenar campos del formulario
function fillFormFields(components) {
    console.log('Rellenando campos del formulario:', components);

    if (components.calle) {
        const input = document.getElementById('calle');
        if (input) {
            input.value = components.calle;
            console.log('✓ Calle:', components.calle);
        }
    }
    if (components.colonia) {
        const input = document.getElementById('colonia');
        if (input) {
            input.value = components.colonia;
            console.log('✓ Colonia:', components.colonia);
        }
    }
    if (components.estado) {
        const input = document.getElementById('estado_rep');
        if (input) {
            input.value = components.estado;
            console.log('✓ Estado:', components.estado);
        }
    }
}

// ── Mostrar estado (loading, success, error, info)
function showStatus(type, message) {
    const statusDiv = document.getElementById('ubicacionStatus');
    if (!statusDiv) return;

    const statusClasses = {
        'loading': 'bg-light border-secondary text-dark',
        'success': 'bg-success text-white border-success',
        'error': 'bg-danger text-white border-danger',
        'warning': 'bg-warning text-dark border-warning',
        'info': 'bg-info text-white border-info',
    };

    const classes = statusClasses[type] || 'bg-light border-secondary';

    statusDiv.innerHTML = message;
    statusDiv.className = `alert alert border-2 ${classes}`;
    statusDiv.style.display = 'block';

    console.log(`[${type.toUpperCase()}]`, message);
}

// ── Inicialización cuando el DOM está listo
document.addEventListener('DOMContentLoaded', async function() {
    console.log('Inicializando mapa comercial...');

    try {
        await loadGoogleMapsAPI();
        console.log('✓ Google Maps API cargado');

        initMap();
        console.log('✓ Mapa inicializado');

        // Mensaje instructivo
        showStatus('info', 
            '<i class="bi bi-geo-alt"></i> Click en <strong>"Obtener Ubicación"</strong> para detectar automáticamente, o haz click en el mapa'
        );

        // Event listener: Botón "Obtener Ubicación" - intenta GPS primero
        const btnObtener = document.getElementById('btnObtenerUbicacion');
        if (btnObtener) {
            btnObtener.addEventListener('click', function(e) {
                e.preventDefault();
                obtenerUbicacionDelUsuario();
            });
        }
    } catch (error) {
        console.error('Error al inicializar mapa:', error);
        showStatus('error', 
            '<i class="bi bi-exclamation-circle"></i> Error al cargar el mapa'
        );
    }
});

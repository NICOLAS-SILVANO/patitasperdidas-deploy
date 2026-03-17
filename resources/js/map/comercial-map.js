/**
 * comercial-map.js
 * Script de Google Maps reutilizable para el perfil comercial y reportes de pérdida.
 */

const MAP_CONTEXTS = {
    comercial: {
        key: 'comercial',
        mapElementId: 'mapContainer',
        statusElementId: 'ubicacionStatus',
        latInputId: 'latitud',
        lngInputId: 'longitud',
        direccionInputId: null,
        direccionDisplayId: null,
        methodInputId: null,
        methodBadgeId: null,
        precisionInputId: null,
        precisionDisplayId: null,
        coordenadasWrapperId: null,
        latDisplayId: null,
        lngDisplayId: null,
        googlePlaceInputId: 'google_place_id',
        mapsUrlInputId: 'google_maps_url',
        requiresAddressFields: true,
        addressFieldIds: ['calle', 'colonia', 'estado_rep'],
        backendButtonId: 'btnObtenerUbicacion',
    },
    'reporte-perdida': {
        key: 'reporte-perdida',
        mapElementId: 'mapContainer',
        statusElementId: 'ubicacionStatus',
        latInputId: 'latitud',
        lngInputId: 'longitud',
        direccionInputId: 'direccion_formateada',
        direccionDisplayId: 'direccionFormateadaTexto',
        methodInputId: 'metodo_ubicacion',
        methodBadgeId: 'metodoUbicacionBadge',
        precisionInputId: 'precision_metros',
        precisionDisplayId: 'precisionUbicacionTexto',
        coordenadasWrapperId: 'coordenadasDisplay',
        latDisplayId: 'latDisplay',
        lngDisplayId: 'lonDisplay',
        googlePlaceInputId: null,
        mapsUrlInputId: null,
        requiresAddressFields: false,
        addressFieldIds: ['calle', 'colonia', 'estado_rep'],
        backendButtonId: 'btnObtenerUbicacion',
    },
};

const ADDRESS_LABELS = {
    calle: 'calle',
    colonia: 'colonia',
    estado: 'estado',
    estado_rep: 'estado',
};

const ADDRESS_CANONICAL_KEYS = {
    estado_rep: 'estado',
};

const LOCALHOST_HOSTNAMES = ['localhost', '127.0.0.1', '[::1]'];

let map;
let marker;
let geocoder;
let contextKey = 'comercial';
let contextConfig = MAP_CONTEXTS.comercial;
let dom = {};

// ── Utilidades de contexto ───────────────────────────────────────────────
function resolveContextKey() {
    const key = window.MAP_CONTEXT;
    if (key && MAP_CONTEXTS[key]) {
        return key;
    }
    return 'comercial';
}

function getElement(id) {
    return id ? document.getElementById(id) : null;
}

function collectDomReferences(cfg) {
    return {
        mapElement: getElement(cfg.mapElementId),
        statusElement: getElement(cfg.statusElementId),
        latInput: getElement(cfg.latInputId),
        lngInput: getElement(cfg.lngInputId),
        direccionInput: getElement(cfg.direccionInputId),
        direccionDisplay: getElement(cfg.direccionDisplayId),
        methodInput: getElement(cfg.methodInputId),
        methodBadge: getElement(cfg.methodBadgeId),
        precisionInput: getElement(cfg.precisionInputId),
        precisionDisplay: getElement(cfg.precisionDisplayId),
        coordsWrapper: getElement(cfg.coordenadasWrapperId),
        latDisplay: getElement(cfg.latDisplayId),
        lngDisplay: getElement(cfg.lngDisplayId),
        googlePlaceInput: getElement(cfg.googlePlaceInputId),
        mapsUrlInput: getElement(cfg.mapsUrlInputId),
        locationButton: getElement(cfg.backendButtonId),
        addressFields: (cfg.addressFieldIds || []).map((fieldId) => ({
            id: fieldId,
            input: getElement(fieldId),
        })),
    };
}

function canonicalAddressKey(fieldId) {
    return ADDRESS_CANONICAL_KEYS[fieldId] || fieldId;
}

function getAddressPayload() {
    return (dom.addressFields || []).reduce((payload, field) => {
        payload[field.id] = field.input?.value?.trim() || '';
        return payload;
    }, {});
}

function missingAddressFieldIds() {
    return (dom.addressFields || [])
        .filter(({ input }) => !input || !input.value?.trim())
        .map(({ id }) => id);
}

function buildAddressStringFromFields() {
    if (!dom.addressFields || dom.addressFields.length === 0) {
        return '';
    }

    const payload = getAddressPayload();
    const canonicalOrder = ['calle', 'colonia', 'estado'];

    const parts = canonicalOrder
        .map((key) => {
            if (key === 'estado') {
                return payload.estado_rep || payload.estado || '';
            }
            return payload[key] || '';
        })
        .filter((value) => value.length > 0);

    return parts.join(', ');
}

function canUseDeviceGeolocation() {
    if (!navigator.geolocation) {
        return false;
    }

    if (window.isSecureContext) {
        return true;
    }

    return LOCALHOST_HOSTNAMES.includes(window.location.hostname);
}

// ── Carga de Google Maps ────────────────────────────────────────────────
function loadGoogleMapsAPI() {
    return new Promise((resolve, reject) => {
        if (window.google && window.google.maps) {
            resolve();
            return;
        }

        const apiKey = window.GOOGLE_MAPS_API_KEY;
        if (!apiKey) {
            reject(new Error('API Key no configurada en window.GOOGLE_MAPS_API_KEY'));
            return;
        }

        const script = document.createElement('script');
        script.src = `https://maps.googleapis.com/maps/api/js?key=${apiKey}&libraries=places`;
        script.async = true;
        script.onload = resolve;
        script.onerror = reject;
        document.head.appendChild(script);
    });
}

// ── Inicialización ──────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', async () => {
    contextKey = resolveContextKey();
    contextConfig = MAP_CONTEXTS[contextKey] ?? MAP_CONTEXTS.comercial;
    dom = collectDomReferences(contextConfig);

    if (!dom.mapElement) {
        console.warn(`[map] No se encontró el contenedor para el contexto "${contextKey}"`);
        return;
    }

    try {
        await loadGoogleMapsAPI();
        geocoder = new google.maps.Geocoder();
        initMap();
        attachEventListeners();
        showInitialStatus();
    } catch (error) {
        console.error('[map] Error al cargar Google Maps:', error);
        showStatus('error', '<i class="bi bi-exclamation-circle"></i> No se pudo cargar el mapa.');
    }
});

function initMap() {
    const defaultCenter = { lat: 25.6866, lng: -100.3161 };

    map = new google.maps.Map(dom.mapElement, {
        zoom: 15,
        center: defaultCenter,
        mapTypeId: 'roadmap',
    });

    marker = new google.maps.Marker({
        position: defaultCenter,
        map: map,
        draggable: true,
    });

    marker.addListener('dragend', onMarkerDragEnd);
    map.addListener('click', onMapClick);

    loadExistingCoordinates();
}

function attachEventListeners() {
    if (dom.locationButton) {
        dom.locationButton.addEventListener('click', (event) => {
            event.preventDefault();
            obtenerUbicacionDelUsuario();
        });
    }
}

function showInitialStatus() {
    const message = contextKey === 'reporte-perdida'
        ? '<i class="bi bi-geo-alt"></i> Usa el GPS o toca el mapa para fijar el punto exacto.'
        : '<i class="bi bi-geo-alt"></i> Completa calle, colonia y estado para validar automáticamente.';
    showStatus('info', message);
}

// ── Gestión de coordenadas ─────────────────────────────────────────────
function loadExistingCoordinates() {
    const lat = parseFloat(dom.latInput?.value);
    const lng = parseFloat(dom.lngInput?.value);

    if (Number.isFinite(lat) && Number.isFinite(lng)) {
        const position = { lat, lng };
        marker.setPosition(position);
        map.setCenter(position);
        updateCoordinateDisplay(lat, lng);
    }
}

function saveCoordinatesToForm(position) {
    const latValue = typeof position.lat === 'function' ? position.lat() : position.lat;
    const lngValue = typeof position.lng === 'function' ? position.lng() : position.lng;

    if (dom.latInput) {
        dom.latInput.value = Number(latValue).toFixed(6);
    }
    if (dom.lngInput) {
        dom.lngInput.value = Number(lngValue).toFixed(6);
    }
    if (dom.mapsUrlInput) {
        dom.mapsUrlInput.value = `https://www.google.com/maps/search/?api=1&query=${latValue},${lngValue}`;
    }

    updateCoordinateDisplay(latValue, lngValue);
}

function updateCoordinateDisplay(lat, lng) {
    if (dom.latDisplay) {
        dom.latDisplay.textContent = Number(lat).toFixed(6);
    }
    if (dom.lngDisplay) {
        dom.lngDisplay.textContent = Number(lng).toFixed(6);
    }
    if (dom.coordsWrapper) {
        dom.coordsWrapper.style.display = 'block';
    }
}

function updateDireccionFormateada(text) {
    if (dom.direccionInput) {
        dom.direccionInput.value = text || '';
    }
    if (dom.direccionDisplay) {
        dom.direccionDisplay.textContent = text || 'Sin dirección referenciada';
    }
}

function setMetodoUbicacion(method, accuracy = null) {
    if (!dom.methodInput) {
        return;
    }
    dom.methodInput.value = method;

    if (dom.methodBadge) {
        const isGps = method === 'gps';
        dom.methodBadge.textContent = isGps ? 'GPS del dispositivo' : 'Marcador manual';
        dom.methodBadge.className = isGps
            ? 'badge bg-success-subtle text-success-emphasis'
            : 'badge bg-secondary-subtle text-secondary-emphasis';
    }

    if (dom.precisionInput) {
        dom.precisionInput.value = accuracy && Number.isFinite(accuracy)
            ? Number(accuracy).toFixed(2)
            : '';
    }

    if (dom.precisionDisplay) {
        if (method === 'gps' && accuracy && Number.isFinite(accuracy)) {
            dom.precisionDisplay.textContent = `Precisión estimada ±${Number(accuracy).toFixed(2)} m`;
        } else if (method === 'gps') {
            dom.precisionDisplay.textContent = 'Precisión estimada por GPS del dispositivo.';
        } else {
            dom.precisionDisplay.textContent = 'Precisión manual: ajusta el marcador hasta el punto exacto.';
        }
    }
}

// ── Eventos del mapa ───────────────────────────────────────────────────
async function onMarkerDragEnd() {
    const position = marker.getPosition();
    map.setCenter(position);
    saveCoordinatesToForm(position);
    handleManualSelection();
}

async function onMapClick(event) {
    const position = event.latLng;
    marker.setPosition(position);
    map.setCenter(position);
    marker.setAnimation(google.maps.Animation.BOUNCE);
    setTimeout(() => marker.setAnimation(null), 700);
    saveCoordinatesToForm(position);
    handleManualSelection();
}

function handleManualSelection() {
    if (contextKey === 'reporte-perdida') {
        setMetodoUbicacion('manual');
    }
    processLocationClick();
}

async function processLocationClick() {
    if (contextConfig.requiresAddressFields) {
        const missing = missingAddressFieldIds();
        if (missing.length === 0) {
            await callBackendForLocation(getAddressPayload());
            return;
        }

        const prettyNames = missing.map((field) => ADDRESS_LABELS[field] || field);
        showStatus('info', `<i class="bi bi-info-circle"></i> Completa ${prettyNames.join(', ')} para validar automáticamente.`);
        return;
    }

    await reverseGeocodeLocation(marker.getPosition());
}

// ── Backend (solo perfil comercial) ─────────────────────────────────────
async function callBackendForLocation(addressValues = {}) {
    const ajaxUrl = dom.locationButton?.dataset?.url;
    if (!ajaxUrl) {
        showStatus('error', '<i class="bi bi-exclamation-circle"></i> No se configuró la URL para validar.');
        return;
    }

    const payload = {
        calle: addressValues.calle || '',
        colonia: addressValues.colonia || '',
        estado_rep: addressValues.estado_rep || addressValues.estado || '',
    };

    showStatus('loading', '<i class="bi bi-hourglass-split"></i> Validando ubicación…');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    try {
        const response = await fetch(ajaxUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify(payload),
        });

        const data = await response.json();
        if (!data.success) {
            showStatus('error', `<i class="bi bi-geo-slash"></i> ${data.message || 'No se pudo validar la dirección.'}`);
            return;
        }

        const position = new google.maps.LatLng(data.latitud, data.longitud);
        marker.setPosition(position);
        map.setCenter(position);
        marker.setAnimation(google.maps.Animation.BOUNCE);
        setTimeout(() => marker.setAnimation(null), 750);

        saveCoordinatesToForm(position);
        if (dom.googlePlaceInput) {
            dom.googlePlaceInput.value = data.google_place_id || '';
        }
        if (dom.mapsUrlInput && data.google_maps_url) {
            dom.mapsUrlInput.value = data.google_maps_url;
        }

        showStatus('success', `<i class="bi bi-check-circle"></i> ¡Ubicación verificada!<br><small>${data.formatted_address}</small>`);
    } catch (error) {
        console.error('[map] Error llamando al backend:', error);
        showStatus('error', '<i class="bi bi-exclamation-circle"></i> Error al validar la ubicación.');
    }
}

// ── Geolocalización ────────────────────────────────────────────────────
function obtenerUbicacionDelUsuario() {
    showStatus('loading', '<i class="bi bi-hourglass-split"></i> Intentando detectar tu ubicación…');

    if (!canUseDeviceGeolocation()) {
        showStatus('info', '<i class="bi bi-info-circle"></i> Tu navegador bloqueó el GPS. Intentaremos ubicarte con la dirección escrita.');
        geocodeManualAddress();
        return;
    }

    navigator.geolocation.getCurrentPosition(
        async (position) => {
            const { latitude, longitude, accuracy } = position.coords;
            await procesarUbicacionCapturada(latitude, longitude, accuracy);
        },
        async (error) => {
            if (error?.code === error.PERMISSION_DENIED) {
                showStatus('warning', '<i class="bi bi-exclamation-triangle"></i> No autorizaste el acceso al GPS. Puedes ajustar el marcador o usar la dirección manual.');
            } else {
                showStatus('warning', '<i class="bi bi-info-circle"></i> No pudimos usar el GPS. Intentaremos con la dirección capturada.');
            }

            await geocodeManualAddress();
        },
        { enableHighAccuracy: true, timeout: 8000, maximumAge: 0 },
    );
}

async function procesarUbicacionCapturada(lat, lng, accuracy = null) {
    const position = new google.maps.LatLng(lat, lng);
    marker.setPosition(position);
    map.setCenter(position);
    marker.setAnimation(google.maps.Animation.BOUNCE);
    setTimeout(() => marker.setAnimation(null), 750);

    saveCoordinatesToForm(position);
    if (contextKey === 'reporte-perdida') {
        setMetodoUbicacion('gps', accuracy);
    }
    await reverseGeocodeLocation(position);
}

async function geocodeManualAddress() {
    if (!geocoder || !dom.addressFields || dom.addressFields.length === 0) {
        return false;
    }

    const missing = missingAddressFieldIds();
    if (missing.length > 0) {
        const prettyNames = missing.map((field) => ADDRESS_LABELS[field] || field);
        showStatus('info', `<i class="bi bi-info-circle"></i> Completa ${prettyNames.join(', ')} para ubicarte manualmente.`);
        return false;
    }

    const addressString = buildAddressStringFromFields();
    if (!addressString) {
        showStatus('warning', '<i class="bi bi-info-circle"></i> Ingresa la dirección completa para ubicarte sin GPS.');
        return false;
    }

    showStatus('loading', '<i class="bi bi-hourglass-split"></i> Buscando la dirección ingresada…');

    return new Promise((resolve) => {
        geocoder.geocode({ address: addressString }, async (results, status) => {
            if (status === 'OK' && Array.isArray(results) && results.length > 0) {
                const result = results[0];
                const position = result.geometry.location;

                marker.setPosition(position);
                map.setCenter(position);
                marker.setAnimation(google.maps.Animation.BOUNCE);
                setTimeout(() => marker.setAnimation(null), 750);

                saveCoordinatesToForm(position);
                if (contextKey === 'reporte-perdida') {
                    setMetodoUbicacion('manual');
                }

                const components = parseAddressComponents(result.address_components);
                fillFormFields(components);
                updateDireccionFormateada(result.formatted_address);

                showStatus('success', `<i class="bi bi-check-circle"></i> Ubicamos la dirección capturada.<br><small>${result.formatted_address}</small>`);
                resolve(true);
                return;
            }

            showStatus('error', '<i class="bi bi-geo-slash"></i> No encontramos la dirección. Ajusta los datos o mueve el marcador manualmente.');
            resolve(false);
        });
    });
}

// ── Reverse geocoding ──────────────────────────────────────────────────
function reverseGeocodeLocation(location) {
    if (!geocoder) {
        return Promise.resolve();
    }

    showStatus('loading', '<i class="bi bi-hourglass-split"></i> Calculando dirección aproximada…');
    return new Promise((resolve) => {
        geocoder.geocode({ location }, (results, status) => {
            if (status === 'OK' && Array.isArray(results) && results.length > 0) {
                const result = results[0];
                const formatted = result.formatted_address;

                if (dom.googlePlaceInput) {
                    dom.googlePlaceInput.value = result.place_id || '';
                }
                if (dom.addressFields && dom.addressFields.length > 0) {
                    const components = parseAddressComponents(result.address_components);
                    fillFormFields(components);
                }

                updateDireccionFormateada(formatted);
                showStatus('success', `<i class="bi bi-check-circle"></i> Ubicación capturada<br><small>${formatted}</small>`);
            } else {
                const lat = dom.latInput?.value || '';
                const lng = dom.lngInput?.value || '';
                showStatus('warning', `<i class="bi bi-exclamation-triangle"></i> Ubicación guardada sin dirección.<br><small>Coordenadas: ${lat}, ${lng}</small>`);
            }
            resolve();
        });
    });
}

function parseAddressComponents(addressComponents) {
    const components = { calle: '', colonia: '', estado: '' };
    const coloniaTypes = [
        'sublocality',
        'sublocality_level_1',
        'sublocality_level_2',
        'sublocality_level_3',
        'neighborhood',
        'administrative_area_level_3',
        'administrative_area_level_2',
    ];

    if (!Array.isArray(addressComponents)) {
        return components;
    }

    addressComponents.forEach((component) => {
        const { types = [], long_name: longName, short_name: shortName } = component;
        if (types.includes('street_number')) {
            components.calle = longName + (components.calle ? ` ${components.calle}` : '');
        }
        if (types.includes('route')) {
            components.calle = components.calle ? `${components.calle} ${longName}` : longName;
        }
        if (!components.colonia && coloniaTypes.some((type) => types.includes(type))) {
            components.colonia = longName;
        }
        if (types.includes('administrative_area_level_1')) {
            components.estado = shortName || longName;
        }
    });

    components.calle = components.calle.trim().replace(/\s+/g, ' ');
    return components;
}

function fillFormFields(components) {
    if (!components || !dom.addressFields || dom.addressFields.length === 0) {
        return;
    }

    dom.addressFields.forEach(({ id, input }) => {
        if (!input) {
            return;
        }

        const canonical = canonicalAddressKey(id);
        const value = components[canonical];
        if (value) {
            input.value = value;
        }
    });
}

// ── UI helpers ─────────────────────────────────────────────────────────
function showStatus(type, message) {
    if (!dom.statusElement) {
        return;
    }

    const statusClasses = {
        loading: 'bg-light border-secondary text-dark',
        success: 'bg-success text-white border-success',
        error: 'bg-danger text-white border-danger',
        warning: 'bg-warning text-dark border-warning',
        info: 'bg-info text-white border-info',
    };

    dom.statusElement.innerHTML = message;
    dom.statusElement.className = `alert border-2 ${statusClasses[type] || 'bg-light border-secondary'}`;
    dom.statusElement.style.display = 'block';
}

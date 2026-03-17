let googleMapsLoaderPromise = null;

function loadGoogleMapsApi() {
    if (window.google && window.google.maps) {
        return Promise.resolve();
    }

    if (googleMapsLoaderPromise) {
        return googleMapsLoaderPromise;
    }

    const apiKey = window.GOOGLE_MAPS_API_KEY;
    if (!apiKey) {
        return Promise.reject(new Error('Missing Google Maps API key.'));
    }

    googleMapsLoaderPromise = new Promise((resolve, reject) => {
        const script = document.createElement('script');
        script.src = `https://maps.googleapis.com/maps/api/js?key=${apiKey}`;
        script.async = true;
        script.onerror = () => reject(new Error('Google Maps failed to load.'));
        script.onload = resolve;
        document.head.appendChild(script);
    });

    return googleMapsLoaderPromise;
}

function renderPlaceholder(node, message = 'Sin coordenadas registradas') {
    node.classList.add('lost-highlight__map--empty');
    node.innerHTML = `<div class="lost-highlight__map-placeholder">${message}</div>`;
}

function initHighlightMaps() {
    const mapNodes = Array.from(document.querySelectorAll('.lost-highlight__map'));
    if (mapNodes.length === 0) {
        return;
    }

    loadGoogleMapsApi()
        .then(() => {
            mapNodes.forEach((node) => {
                const lat = parseFloat(node.dataset.lat);
                const lng = parseFloat(node.dataset.lng);

                if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
                    renderPlaceholder(node);
                    return;
                }

                const map = new google.maps.Map(node, {
                    zoom: 15,
                    center: { lat, lng },
                    mapTypeId: 'roadmap',
                    disableDefaultUI: true,
                    zoomControl: false,
                    fullscreenControl: false,
                    streetViewControl: false,
                    mapTypeControl: false,
                    keyboardShortcuts: false,
                    draggable: false,
                    gestureHandling: 'none',
                    clickableIcons: false,
                });

                new google.maps.Marker({
                    map,
                    position: { lat, lng },
                    title: node.dataset.label || 'Última ubicación',
                    animation: google.maps.Animation.DROP,
                });
            });
        })
        .catch((error) => {
            console.error('[highlight-map] Unable to load Google Maps', error);
            mapNodes.forEach((node) => renderPlaceholder(node, 'Mapa no disponible en este momento'));
        });
}

document.addEventListener('DOMContentLoaded', initHighlightMaps);

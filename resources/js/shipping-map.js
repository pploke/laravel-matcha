import L from 'leaflet';

/**
 * Peta titik pengantaran.
 *
 * Modul ini hanya mengurusi peta dan marker. Penulisan input hidden, debounce,
 * request estimasi, dan perhitungan total ada di app.js (onPointChange).
 *
 * @param {{
 *   mapEl: HTMLElement,
 *   store: { lat: number, lng: number },
 *   initial: { lat: number, lng: number } | null,
 *   onPointChange: (lat: number, lng: number) => void,
 * }} options
 */
export function createShippingMap({ mapEl, store, initial, onPointChange }) {
    const map = L.map(mapEl, {
        center: [store.lat, store.lng],
        zoom: 14,
        scrollWheelZoom: false,
    });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution:
            '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    }).addTo(map);

    L.marker([store.lat, store.lng], {
        icon: L.divIcon({
            className: 'store-marker',
            html: '<span class="flex h-6 w-6 items-center justify-center rounded-full border-2 border-white bg-matcha-700 text-white shadow-lg"><i class="bi bi-shop"></i></span>',
            iconSize: [24, 24],
            iconAnchor: [12, 12],
        }),
    })
        .addTo(map)
        .bindTooltip('Gerai Telang', { direction: 'top', offset: [0, -10] });

    const customerPinIcon = L.divIcon({
        className: 'customer-marker',
        html: '<span class="flex h-8 w-8 items-center justify-center rounded-full border-2 border-white bg-rose-600 text-white shadow-lg"><i class="bi bi-geo-alt-fill text-base leading-none"></i></span>',
        iconSize: [32, 32],
        iconAnchor: [16, 16],
        tooltipAnchor: [0, -16],
    });

    let marker = null;

    const placeMarker = (lat, lng) => {
        const position = [lat, lng];

        if (!marker) {
            marker = L.marker(position, {
                draggable: true,
                icon: customerPinIcon,
            })
                .addTo(map)
                .bindTooltip('Lokasi pengantaran', { direction: 'top', offset: [0, -14] });

            marker.on('dragend', () => {
                const { lat: nextLat, lng: nextLng } = marker.getLatLng();
                onPointChange(nextLat, nextLng);
            });
        } else {
            marker.setLatLng(position);
        }
    };

    map.on('click', (event) => {
        onPointChange(event.latlng.lat, event.latlng.lng);
    });

    const hasInitial = Number.isFinite(initial?.lat) && Number.isFinite(initial?.lng);

    if (hasInitial) {
        placeMarker(initial.lat, initial.lng);
    }

    return {
        /** Pasang marker secara programatis (geolocation / restore old input). */
        setPoint(lat, lng) {
            placeMarker(lat, lng);
            map.panTo([lat, lng], { animate: true });
        },

        /** Peta sering diinit saat container masih hidden; panggil ini saat ditampilkan. */
        invalidateSize() {
            map.invalidateSize();
        },

        focus() {
            map.invalidateSize();
            if (marker) {
                map.panTo(marker.getLatLng(), { animate: true });
            } else {
                map.setView([store.lat, store.lng], 14);
            }
        },
    };
}
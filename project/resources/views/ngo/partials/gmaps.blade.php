{{-- Google Maps loader & helpers — requires $ngoSettings->google_maps_api_key --}}
@php $gmapsKey = $ngoSettings->google_maps_api_key ?? ''; @endphp
@if($gmapsKey)
<script>
window.NgoGmaps = {
    key: @json($gmapsKey),
    _promise: null,
    load() {
        if (window.google && window.google.maps) return Promise.resolve();
        if (this._promise) return this._promise;
        this._promise = new Promise((resolve, reject) => {
            const s = document.createElement('script');
            s.src = 'https://maps.googleapis.com/maps/api/js?key=' + encodeURIComponent(this.key) + '&libraries=places,geometry';
            s.async = true;
            s.onload = resolve;
            s.onerror = reject;
            document.head.appendChild(s);
        });
        return this._promise;
    },
    geocode(lat, lng, cb) {
        const geocoder = new google.maps.Geocoder();
        geocoder.geocode({ location: { lat: parseFloat(lat), lng: parseFloat(lng) } }, (results, status) => {
            cb(status === 'OK' && results[0] ? results[0].formatted_address : '');
        });
    },
    createMap(el, opts) {
        return new google.maps.Map(el, Object.assign({
            zoom: 15,
            center: { lat: 23.8103, lng: 90.4125 },
            mapTypeControl: true,
            streetViewControl: false,
            fullscreenControl: true,
        }, opts || {}));
    },
    addMarker(map, lat, lng, opts) {
        return new google.maps.Marker(Object.assign({
            map, position: { lat: parseFloat(lat), lng: parseFloat(lng) },
            animation: google.maps.Animation.DROP,
        }, opts || {}));
    },
    fitBounds(map, markers) {
        if (!markers.length) return;
        const bounds = new google.maps.LatLngBounds();
        markers.forEach(m => bounds.extend(m.getPosition()));
        map.fitBounds(bounds);
        if (markers.length === 1) map.setZoom(16);
    },
    distanceKm(lat1, lng1, lat2, lng2) {
        const a = new google.maps.LatLng(lat1, lng1);
        const b = new google.maps.LatLng(lat2, lng2);
        return (google.maps.geometry.spherical.computeDistanceBetween(a, b) / 1000).toFixed(2);
    }
};
</script>
@else
<script>
window.NgoGmaps = {
    load() { return Promise.reject(new Error('no_key')); },
    missingKey: true
};
</script>
@endif

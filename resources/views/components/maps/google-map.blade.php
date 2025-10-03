{{-- Google Maps Component --}}
@props([
    'id' => 'map',
    'height' => 'h-72',
    'lat' => -7.1234567,
    'lng' => 112.6123456,
    'zoom' => 15,
    'title' => 'PT Dewanata Rack Indo',
    'address' => 'Jl. Kepatihan Industri II No. 88A, Menganti, Gresik, Jawa Timur',
    'phone' => '+62 812-3456-7890',
])

<div {{ $attributes->merge(['class' => 'w-full ' . $height]) }}>
    <div id="{{ $id }}" class="w-full h-full rounded-lg"></div>
</div>

@push('scripts')
    <script>
        function initMap{{ ucfirst($id) }}() {
            // Koordinat lokasi
            const location = {
                lat: {{ $lat }},
                lng: {{ $lng }}
            };

            // Opsi untuk peta
            const map = new google.maps.Map(document.getElementById("{{ $id }}"), {
                zoom: {{ $zoom }},
                center: location,
                mapTypeControl: true,
                streetViewControl: true,
                fullscreenControl: true,
                zoomControl: true,
                styles: [{
                        "featureType": "all",
                        "elementType": "geometry.fill",
                        "stylers": [{
                            "weight": "2.00"
                        }]
                    },
                    {
                        "featureType": "all",
                        "elementType": "geometry.stroke",
                        "stylers": [{
                            "color": "#9c9c9c"
                        }]
                    },
                    {
                        "featureType": "landscape",
                        "elementType": "geometry.fill",
                        "stylers": [{
                            "color": "#ffffff"
                        }]
                    },
                    {
                        "featureType": "water",
                        "elementType": "geometry.fill",
                        "stylers": [{
                            "color": "#c8d7d4"
                        }]
                    }
                ]
            });

            // Marker untuk lokasi
            const marker = new google.maps.Marker({
                position: location,
                map: map,
                title: "{{ $title }}",
                icon: {
                    url: "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 24 24' fill='%23dc2626'%3E%3Cpath d='M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z'/%3E%3C/svg%3E",
                    scaledSize: new google.maps.Size(40, 40),
                    anchor: new google.maps.Point(20, 40)
                }
            });

            // Info window untuk marker
            const infoWindow = new google.maps.InfoWindow({
                content: `
                <div style="max-width: 300px; padding: 10px;">
                    <h3 style="margin: 0 0 10px 0; color: #1f2937; font-size: 16px; font-weight: 600;">{{ $title }}</h3>
                    <p style="margin: 0 0 8px 0; color: #4b5563; font-size: 14px;">
                        <strong>Alamat:</strong><br>
                        {{ $address }}
                    </p>
                    <p style="margin: 0 0 8px 0; color: #4b5563; font-size: 14px;">
                        <strong>Telepon:</strong> {{ $phone }}
                    </p>
                    <div style="margin-top: 10px;">
                        <a href="https://maps.google.com/?q={{ urlencode($address) }}" 
                           target="_blank" 
                           style="display: inline-block; background: #dc2626; color: white; padding: 8px 16px; text-decoration: none; border-radius: 6px; font-size: 13px; font-weight: 500;">
                            Buka di Google Maps
                        </a>
                    </div>
                </div>
            `
            });

            // Event listener untuk marker
            marker.addListener("click", () => {
                infoWindow.open(map, marker);
            });

            // Buka info window secara default
            infoWindow.open(map, marker);
        }

        // Initialize map when page loads
        if (typeof google !== 'undefined' && google.maps) {
            initMap{{ ucfirst($id) }}();
        } else {
            window.addEventListener('load', function() {
                if (typeof google !== 'undefined' && google.maps) {
                    initMap{{ ucfirst($id) }}();
                } else {
                    console.warn('Google Maps API not loaded for {{ $id }}');
                    document.getElementById('{{ $id }}').innerHTML =
                        '<div style="display: flex; align-items: center; justify-content: center; height: 100%; background: #f3f4f6; color: #6b7280;">' +
                        '<p>Maps tidak dapat dimuat. <a href="https://maps.google.com/?q={{ urlencode($address) }}" target="_blank" style="color: #dc2626;">Lihat di Google Maps</a></p>' +
                        '</div>';
                }
            });
        }
    </script>
@endpush

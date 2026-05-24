@extends('admin.partials.admin')

@section('title', 'Map')

@push('style')

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
@endpush



@section('content')
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-xxl p-0">
            <div class="content-header row">
                <div class="content-header-left col-md-9 col-12 mb-2">
                    <h2 class="content-header-title float-start mb-0">
                        Artisan Map
                    </h2>
                </div>
            </div>
            <div class="content-body">
                <div class="card">
                    <div class="card-body">
                        <div id="map" style="height:600px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection




@push('script')
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script>
        const artisans = @json($artisans);
        var map = L.map('map').setView([36.3650, 6.6147], 13);
        // function getIcon(artisanatName) {
        //     let iconUrl = '/icons/default.png';

        //     const name = artisanatName.toLowerCase();

        //     if (name.includes('plomb')) {
        //         iconUrl = '/icons/plumber.png';
        //     }
        //     else if (name.includes('menuis') || name.includes('carpent')) {
        //         iconUrl = '/icons/carpenter.png';
        //     }
        //     else if (name.includes('electric')) {
        //         iconUrl = '/icons/electrician.png';
        //     }

        //     return L.icon({
        //         iconUrl: iconUrl,
        //         iconSize: [32, 32],
        //         iconAnchor: [16, 32],
        //         popupAnchor: [0, -32],
        //     });
        // }

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // L.marker([36.3650, 6.6147])
        //     .addTo(map)
        //     .bindPopup('Constantine')
        //     .openPopup();
        var markers = [];
        artisans.forEach(function(artisan) {

            if (artisan.profile && artisan.profile.latitude && artisan.profile.longitude) {

                var lat = artisan.profile.latitude;
                var lng = artisan.profile.longitude;

                var marker = L.marker([lat, lng])
                    .addTo(map)
                    .bindPopup(
                        `<b>${artisan.name}</b><br>
                        ${artisan.artisanat?.name ?? ''}<br>
                        ${artisan.profile?.city ?? ''}`
                    );

                markers.push(marker);
            }
        });
    </script>
@endpush

@extends('front.app')

@section('seo')
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $meta_description }}">
    <meta name="keywords" content="{{ $meta_keywords }}">

    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $meta_description }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ route('asset') }}">
    <link rel="canonical" href="{{ route('asset') }}">
    @if ($favicon)
        <meta property="og:image" content="{{ \App\Models\SettingWebsite::resolveMediaUrl($favicon) }}">
    @endif
@endsection

@section('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <style>
        #map {
            height: 560px;
            z-index: 1;
        }
        @media (min-width: 1024px) {
            #map {
                height: 680px;
            }
        }
    </style>
@endsection

@section('content')
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <div class="pb-6 border-b border-line mb-8">
            <h1 class="font-serif font-bold text-3xl sm:text-4xl text-ink">Peta Aset Majelis Ulama Indonesia</h1>
            <p class="mt-2 text-sm sm:text-base text-muted">Kota Bukittinggi, Sumatera Barat</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-9">
                <div id="map" class="w-full rounded-2xl border border-line bg-sand"></div>
            </div>

            <aside class="lg:col-span-3">
                <div class="bg-white border border-line rounded-2xl p-5">
                    <h2 class="font-serif font-bold text-lg text-ink pb-3 border-b border-line">Legenda Aset</h2>
                    <ul class="mt-3 divide-y divide-line text-sm">
                        @forelse ($assets_type as $assetType)
                            <li class="py-3 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    @if ($assetType->icon)
                                        <img src="{{ asset('storage/' . $assetType->icon) }}" alt="" width="28" height="28"
                                            class="w-7 h-7 object-contain shrink-0">
                                    @endif
                                    <span class="font-medium text-ink truncate">{{ $assetType->name }}</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-emeraldMui-wash text-emeraldMui-dark text-xs font-bold shrink-0">
                                    {{ $assetType->assets->count() }}
                                </span>
                            </li>
                        @empty
                            <li class="py-4 text-sm text-muted">Belum ada kategori aset terdaftar.</li>
                        @endforelse
                    </ul>
                </div>
            </aside>
        </div>
    </main>
@endsection

@section('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        (function () {
            const data = @json($assets_type);
            const assetGroups = {};

            function esc(str) {
                if (!str) return '';
                return String(str)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            data.forEach(function (type) {
                const group = L.layerGroup();
                assetGroups[type.name] = group;

                const markerOptions = {};
                if (type.icon) {
                    markerOptions.icon = L.icon({
                        iconUrl: '/storage/' + type.icon,
                        iconSize: [32, 32],
                        iconAnchor: [16, 32],
                        popupAnchor: [0, -32]
                    });
                }

                (type.assets || []).forEach(function (asset) {
                    if (!asset.latitude || !asset.longitude) return;
                    const marker = L.marker([asset.latitude, asset.longitude], markerOptions).addTo(group);

                    let html = '<div style="max-width:260px;font-family:sans-serif;font-size:13px;">';
                    html += '<strong style="font-size:15px;color:#16201B;">' + esc(asset.name) + '</strong>';
                    if (asset.image) {
                        html += '<div style="margin:8px 0;"><img src="/storage/' + esc(asset.image) + '" alt="' + esc(asset.name) + '" width="220" height="130" style="width:100%;height:120px;object-fit:cover;border-radius:6px;"></div>';
                    }
                    if (asset.description) {
                        html += '<p style="margin:6px 0;color:#4A5750;">' + esc(asset.description) + '</p>';
                    }
                    if (asset.address) html += '<div><strong>Alamat:</strong> ' + esc(asset.address) + '</div>';
                    if (asset.phone) html += '<div><strong>Telepon:</strong> <a href="tel:' + esc(asset.phone) + '">' + esc(asset.phone) + '</a></div>';
                    if (asset.email) html += '<div><strong>Email:</strong> <a href="mailto:' + esc(asset.email) + '">' + esc(asset.email) + '</a></div>';
                    if (asset.website) html += '<div><strong>Website:</strong> <a href="' + esc(asset.website) + '" target="_blank" rel="noopener noreferrer">' + esc(asset.website) + '</a></div>';
                    html += '</div>';

                    marker.bindPopup(html);
                });
            });

            const osm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            });
            const openTopoMap = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap, OpenTopoMap'
            });

            const map = L.map('map', {
                center: [-0.3051158430561598, 100.36946868126212],
                zoom: 13,
                layers: [osm]
            });

            Object.values(assetGroups).forEach(function (g) { g.addTo(map); });
            L.control.layers({ 'OpenStreetMap': osm, 'OpenTopoMap': openTopoMap }, assetGroups).addTo(map);
        })();
    </script>
@endsection

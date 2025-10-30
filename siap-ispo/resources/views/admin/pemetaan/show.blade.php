@extends('layouts.app')

@section('content')
<style>
    :root {
        --primary-color: #2c7c3d;
        --secondary-color: #f5a623;
        --light-bg: #f8fafc;
        --card-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    .card {
        border-radius: 12px;
        border: none;
        box-shadow: var(--card-shadow);
    }
    .card-header-pemetaan {
        background: linear-gradient(135deg, var(--primary-color) 0%, #1a3e23 100%);
        color: white;
        padding: 1.5rem;
    }
    .card-title-pemetaan {
        font-weight: 600;
        margin: 0;
    }
    .detail-card {
        border-left: 4px solid var(--primary-color);
    }
    .info-label {
        font-weight: 600;
        color: #495057;
        min-width: 150px;
    }
    .info-value {
        color: #6c757d;
    }
    .badge-status {
        font-size: 0.9em;
        padding: 0.5em 1em;
    }
    .map-container {
        height: 400px;
        border-radius: 8px;
        overflow: hidden;
        border: 2px solid #e9ecef;
    }
    .layer-controls {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 1000;
        background: white;
        padding: 10px;
        border-radius: 5px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }
    .layer-btn {
        margin: 5px;
        padding: 8px 12px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 12px;
    }
    .layer-btn.active {
        background: var(--primary-color);
        color: white;
    }
</style>

<div class="container-fluid my-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg">
                <div class="card-header-pemetaan d-flex justify-content-between align-items-center">
                    <h4 class="card-title-pemetaan">
                        <i class="fas fa-eye me-2"></i> Detail Data Pemetaan: {{ $perkebunan->id_lahan }}
                    </h4>
                    <div>
                        <a href="{{ route('admin.pemetaan.index') }}" class="btn btn-light btn-sm me-2">
                            <i class="fas fa-arrow-left me-2"></i> Kembali
                        </a>
                        <a href="{{ route('admin.pemetaan.edit', $perkebunan->id) }}" class="btn btn-warning btn-sm me-2">
                            <i class="fas fa-edit me-2"></i> Edit
                        </a>
                        <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete()">
                            <i class="fas fa-trash me-2"></i> Hapus
                        </button>
                    </div>
                </div>

                <div class="card-body p-4">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="row">
                        <!-- Informasi Dasar -->
                        <div class="col-md-6">
                            <div class="card detail-card mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-info-circle me-2 text-primary"></i>
                                        Informasi Dasar
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-sm-4 info-label">ID Lahan</div>
                                        <div class="col-sm-8 info-value fw-bold text-primary">{{ $perkebunan->id_lahan }}</div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-4 info-label">Deskripsi</div>
                                        <div class="col-sm-8 info-value">{{ $perkebunan->deskripsi }}</div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-4 info-label">Lokasi</div>
                                        <div class="col-sm-8 info-value">{{ $perkebunan->desa }}, {{ $perkebunan->kecamatan }}</div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-4 info-label">Pemilik</div>
                                        <div class="col-sm-8 info-value">
                                            @if($perkebunan->pekebun)
                                                {{ $perkebunan->pekebun->name }} ({{ $perkebunan->pekebun->email }})
                                            @else
                                                <span class="text-muted">Admin</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-4 info-label">Luas Lahan</div>
                                        <div class="col-sm-8 info-value">{{ number_format($perkebunan->luas_lahan, 2) }} ha</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Status dan Kesiapan -->
                        <div class="col-md-6">
                            <div class="card detail-card mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-chart-line me-2 text-primary"></i>
                                        Status & Kesiapan
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-sm-4 info-label">Status ISPO</div>
                                        <div class="col-sm-8">
                                            @php
                                                $statusClass = '';
                                                if ($perkebunan->status_ispo == 'Lulus') $statusClass = 'bg-success';
                                                elseif ($perkebunan->status_ispo == 'Dalam Proses') $statusClass = 'bg-warning text-dark';
                                                elseif ($perkebunan->status_ispo == 'Perlu Perbaikan') $statusClass = 'bg-danger';
                                                else $statusClass = 'bg-secondary';
                                            @endphp
                                            <span class="badge {{ $statusClass }} badge-status">{{ $perkebunan->status_ispo }}</span>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-4 info-label">Tingkat Kesiapan</div>
                                        <div class="col-sm-8">
                                            @php
                                                $kesiapanClass = '';
                                                if ($perkebunan->tingkat_kesiapan == 'Siap') $kesiapanClass = 'bg-success';
                                                elseif ($perkebunan->tingkat_kesiapan == 'Dalam Evaluasi') $kesiapanClass = 'bg-warning text-dark';
                                                elseif ($perkebunan->tingkat_kesiapan == 'Belum Siap') $kesiapanClass = 'bg-danger';
                                                else $kesiapanClass = 'bg-secondary';
                                            @endphp
                                            <span class="badge {{ $kesiapanClass }} badge-status">{{ $perkebunan->tingkat_kesiapan }}</span>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-4 info-label">Tipe Geometri</div>
                                        <div class="col-sm-8 info-value text-capitalize">{{ $perkebunan->geometry_type }}</div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-4 info-label">Dibuat Pada</div>
                                        <div class="col-sm-8 info-value">{{ $perkebunan->created_at->format('d F Y H:i') }}</div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-4 info-label">Diupdate Pada</div>
                                        <div class="col-sm-8 info-value">{{ $perkebunan->updated_at->format('d F Y H:i') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Peta dan Data Spasial -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card detail-card">
                                <div class="card-header bg-light">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-map-marked-alt me-2 text-primary"></i>
                                        Data Spasial
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="map-container mb-3 position-relative">
                                                <div id="detailMap"></div>
                                                <div class="layer-controls">
                                                    <button class="layer-btn active" onclick="switchLayer('satellite')">Satelit</button>
                                                    <button class="layer-btn" onclick="switchLayer('street')">Jalan</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Data Geometry (GeoJSON)</label>
                                                <pre class="bg-light p-3 rounded" style="font-size: 0.8rem; max-height: 300px; overflow-y: auto;"><code id="geometryData">{{ json_encode($perkebunan->geometry, JSON_PRETTY_PRINT) }}</code></pre>
                                            </div>
                                            <div class="alert alert-info">
                                                <small>
                                                    <i class="fas fa-info-circle me-2"></i>
                                                    Data spasial dalam format GeoJSON. Gunakan kontrol layer untuk beralih antara peta satelit dan peta jalan.
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Form untuk delete -->
<form id="deleteForm" action="{{ route('admin.pemetaan.destroy', $perkebunan->id) }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<!-- Leaflet CSS & JS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let map;
    let geoJsonLayer;
    let satelitLayer, streetLayer;
    let currentLayer = 'satellite';

    // Initialize map
    function initDetailMap() {
        console.log('Initializing map...');
        
        // Default coordinates Rokan Hilir
        const defaultLat = 2.05;
        const defaultLng = 100.80;
        const defaultZoom = 12;

        // Create map
        map = L.map('detailMap').setView([defaultLat, defaultLng], defaultZoom);

        // Initialize layers
        initLayers();

        // Add scale control
        L.control.scale({ imperial: false }).addTo(map);

        // Try to parse and display geometry data
        try {
            const geometryData = @json($perkebunan->geometry);
            console.log('Geometry Data:', geometryData);
            
            if (geometryData && geometryData.type) {
                displayGeometryOnMap(geometryData);
            } else {
                console.warn('No valid geometry data found');
                showFallbackMarker(defaultLat, defaultLng);
            }
        } catch (error) {
            console.error('Error displaying geometry:', error);
            showFallbackMarker(defaultLat, defaultLng);
        }

        // Add click event to show coordinates
        map.on('click', function(e) {
            const popup = L.popup()
                .setLatLng(e.latlng)
                .setContent(`
                    <div class="text-center">
                        <strong>Koordinat Diklik</strong><br>
                        Lat: ${e.latlng.lat.toFixed(6)}<br>
                        Lng: ${e.latlng.lng.toFixed(6)}
                    </div>
                `)
                .openOn(map);
        });
    }

    // Initialize layers
    function initLayers() {
        // Satellite layer (Esri World Imagery)
        satelitLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri &mdash; Source: Esri, Maxar, Earthstar Geographics, and the GIS User Community',
            maxZoom: 19
        });

        // Street layer
        streetLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        });

        // Add satellite layer by default
        satelitLayer.addTo(map);
    }

    // Switch between layers
    function switchLayer(layerType) {
        // Remove current layer
        if (currentLayer === 'satellite') {
            map.removeLayer(satelitLayer);
        } else {
            map.removeLayer(streetLayer);
        }

        // Add new layer
        if (layerType === 'satellite') {
            satelitLayer.addTo(map);
            currentLayer = 'satellite';
        } else {
            streetLayer.addTo(map);
            currentLayer = 'street';
        }

        // Update button states
        document.querySelectorAll('.layer-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        event.target.classList.add('active');
    }

    // Display geometry on map
    function displayGeometryOnMap(geometryData) {
        // Clear existing layers
        if (geoJsonLayer) {
            map.removeLayer(geoJsonLayer);
        }

        // Style untuk different geometry types
        const getStyle = (type) => {
            const baseStyle = {
                weight: 3,
                opacity: 0.8,
                fillOpacity: 0.4
            };
            
            if (type === 'Point') {
                return null; // Use default marker
            } else if (type === 'Polygon') {
                return {
                    ...baseStyle,
                    color: '#ff4444',
                    fillColor: '#ff4444'
                };
            } else if (type === 'LineString') {
                return {
                    ...baseStyle,
                    color: '#ff8800',
                    fillColor: 'transparent',
                    weight: 4
                };
            } else {
                return {
                    ...baseStyle,
                    color: '#2c7c3d',
                    fillColor: '#2c7c3d'
                };
            }
        };

        // Create GeoJSON layer
        geoJsonLayer = L.geoJSON(geometryData, {
            style: function(feature) {
                return getStyle(feature.geometry.type);
            },
            pointToLayer: function(feature, latlng) {
                return L.marker(latlng, {
                    icon: L.icon({
                        iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-icon.png',
                        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
                        iconSize: [25, 41],
                        iconAnchor: [12, 41],
                        popupAnchor: [1, -34],
                        shadowSize: [41, 41]
                    })
                });
            },
            onEachFeature: function(feature, layer) {
                // Bind popup untuk semua feature types
                const area = calculateArea(feature);
                const popupContent = `
                    <div class="p-2">
                        <h6 class="fw-bold">Detail Lahan</h6>
                        <hr>
                        <p class="mb-1"><strong>ID Lahan:</strong> {{ $perkebunan->id_lahan }}</p>
                        <p class="mb-1"><strong>Deskripsi:</strong> {{ $perkebunan->deskripsi }}</p>
                        <p class="mb-1"><strong>Lokasi:</strong> {{ $perkebunan->desa }}, {{ $perkebunan->kecamatan }}</p>
                        <p class="mb-1"><strong>Status ISPO:</strong> <span class="badge bg-${getStatusColor('{{ $perkebunan->status_ispo }}')}">{{ $perkebunan->status_ispo }}</span></p>
                        <p class="mb-1"><strong>Luas:</strong> ${area.toFixed(2)} ha</p>
                        <p class="mb-0"><strong>Tipe:</strong> {{ $perkebunan->geometry_type }}</p>
                    </div>
                `;
                layer.bindPopup(popupContent);
                
                // Auto open popup untuk points
                if (feature.geometry.type === 'Point') {
                    layer.openPopup();
                }
            }
        }).addTo(map);

        // Fit map bounds to show all features
        if (geoJsonLayer.getBounds().isValid()) {
            map.fitBounds(geoJsonLayer.getBounds().pad(0.1));
            console.log('GeoJSON layer added successfully');
        } else {
            console.warn('Invalid bounds, using default view');
            map.setView([defaultLat, defaultLng], defaultZoom);
        }
    }

    // Calculate area for polygon
    function calculateArea(feature) {
        if (feature.geometry.type === 'Polygon') {
            const coords = feature.geometry.coordinates[0];
            if (coords && coords.length >= 3) {
                // Simple area calculation (approximate)
                let area = 0;
                for (let i = 0; i < coords.length - 1; i++) {
                    area += (coords[i][0] * coords[i+1][1]) - (coords[i+1][0] * coords[i][1]);
                }
                area = Math.abs(area) / 2 * 11132.0 * 11132.0 * Math.cos(2.05 * Math.PI / 180) / 10000;
                return Math.max(area, {{ $perkebunan->luas_lahan }} || 0);
            }
        }
        return {{ $perkebunan->luas_lahan }} || 0;
    }

    // Helper function untuk fallback marker
    function showFallbackMarker(lat, lng) {
        L.marker([lat, lng])
            .addTo(map)
            .bindPopup(`
                <div class="p-2">
                    <h6 class="fw-bold">Lokasi Lahan</h6>
                    <hr>
                    <p class="mb-1"><strong>ID Lahan:</strong> {{ $perkebunan->id_lahan }}</p>
                    <p class="mb-1"><strong>Lokasi:</strong> {{ $perkebunan->desa }}, {{ $perkebunan->kecamatan }}</p>
                    <p class="mb-0"><strong>Catatan:</strong> Data koordinat tidak tersedia</p>
                </div>
            `)
            .openPopup();
    }

    // Helper function untuk status color
    function getStatusColor(status) {
        const colors = {
            'Lulus': 'success',
            'Dalam Proses': 'warning',
            'Perlu Perbaikan': 'danger'
        };
        return colors[status] || 'secondary';
    }

    // Confirm delete function
    function confirmDelete() {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            html: `Data <strong>{{ $perkebunan->id_lahan }}</strong> akan dihapus permanen!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteForm').submit();
            }
        });
    }

    // Initialize when page loads
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM loaded, initializing map...');
        setTimeout(() => {
            initDetailMap();
        }, 100);
    });
</script>
@endsection
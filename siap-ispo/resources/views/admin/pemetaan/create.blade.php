@extends('layouts.app')

@section('content')
<style>
    :root { 
        --primary-color: #2c7c3d; 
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
    .form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 0.5rem;
    }
    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #ddd;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(44, 124, 61, 0.25);
    }
    .map-container {
        height: 300px;
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 1rem;
        border: 2px solid #e9ecef;
    }
    #coordinateMap {
        width: 100%;
        height: 100%;
    }
    .coordinate-input {
        font-family: monospace;
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css"/>

<div class="container-fluid my-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg">
                <div class="card-header-pemetaan d-flex justify-content-between align-items-center">
                    <h4 class="card-title-pemetaan">
                        <i class="fas fa-plus-circle me-2"></i> Tambah Data Perkebunan Baru
                    </h4>
                    <a href="{{ route('admin.pemetaan.index') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-2"></i> Kembali
                    </a>
                </div>

                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.pemetaan.store') }}" method="POST" id="pemetaanForm">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="mb-4 text-primary">
                                    <i class="fas fa-info-circle me-2"></i>Informasi Dasar
                                </h5>

                                <div class="mb-3">
                                    <label for="id_lahan" class="form-label">ID Lahan</label>
                                    <input type="text" class="form-control" id="id_lahan" name="id_lahan" value="{{ old('id_lahan') }}" required>
                                    <div class="form-text">Kode unik untuk identifikasi lahan</div>
                                </div>

                                <div class="mb-3">
                                    <label for="user_id" class="form-label">Pemilik Lahan</label>
                                    <select class="form-select" id="user_id" name="user_id">
                                        <option value="">Pilih Pemilik</option>
                                        @foreach($pekebuns as $pekebun)
                                            <option value="{{ $pekebun->id }}" {{ old('user_id') == $pekebun->id ? 'selected' : '' }}>
                                                {{ $pekebun->name }} ({{ $pekebun->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="form-text">Kosongkan jika dimiliki oleh admin</div>
                                </div>

                                <div class="mb-3">
                                    <label for="deskripsi" class="form-label">Deskripsi</label>
                                    <select class="form-select" id="deskripsi" name="deskripsi" required>
                                        <option value="">Pilih jenis...</option>
                                        <option value="Kebun Sawit" {{ old('deskripsi') == 'Kebun Sawit' ? 'selected' : '' }}>Kebun Sawit</option>
                                        <option value="Titik Kumpul" {{ old('deskripsi') == 'Titik Kumpul' ? 'selected' : '' }}>Titik Kumpul</option>
                                        <option value="Akses Jalan" {{ old('deskripsi') == 'Akses Jalan' ? 'selected' : '' }}>Akses Jalan</option>
                                        <option value="Pabrik Pengolahan" {{ old('deskripsi') == 'Pabrik Pengolahan' ? 'selected' : '' }}>Pabrik Pengolahan</option>
                                    </select>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="desa" class="form-label">Desa</label>
                                        <input type="text" class="form-control" id="desa" name="desa" value="{{ old('desa') }}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="kecamatan" class="form-label">Kecamatan</label>
                                        <input type="text" class="form-control" id="kecamatan" name="kecamatan" value="{{ old('kecamatan') }}" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="status_ispo" class="form-label">Status ISPO</label>
                                    <select class="form-select" id="status_ispo" name="status_ispo" required>
                                        <option value="">Pilih status...</option>
                                        <option value="Lulus" {{ old('status_ispo') == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                                        <option value="Dalam Proses" {{ old('status_ispo') == 'Dalam Proses' ? 'selected' : '' }}>Dalam Proses</option>
                                        <option value="Perlu Perbaikan" {{ old('status_ispo') == 'Perlu Perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="tingkat_kesiapan" class="form-label">Tingkat Kesiapan</label>
                                    <select class="form-select" id="tingkat_kesiapan" name="tingkat_kesiapan" required>
                                        <option value="">Pilih tingkat...</option>
                                        <option value="Siap" {{ old('tingkat_kesiapan') == 'Siap' ? 'selected' : '' }}>Siap</option>
                                        <option value="Dalam Evaluasi" {{ old('tingkat_kesiapan') == 'Dalam Evaluasi' ? 'selected' : '' }}>Dalam Evaluasi</option>
                                        <option value="Belum Siap" {{ old('tingkat_kesiapan') == 'Belum Siap' ? 'selected' : '' }}>Belum Siap</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="luas_lahan" class="form-label">Luas Lahan (ha)</label>
                                    <input type="number" step="0.01" class="form-control" id="luas_lahan" name="luas_lahan" value="{{ old('luas_lahan') }}" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <h5 class="mb-4 text-primary">
                                    <i class="fas fa-map-marked-alt me-2"></i>Data Spasial
                                </h5>

                                <div class="mb-3">
                                    <label for="geometry_type" class="form-label">Tipe Geometri</label>
                                    <select class="form-select" id="geometry_type" name="geometry_type" required onchange="toggleGeometryInput()">
                                        <option value="">Pilih tipe...</option>
                                        <option value="polygon" {{ old('geometry_type') == 'polygon' ? 'selected' : '' }}>Polygon</option>
                                        <option value="point" {{ old('geometry_type') == 'point' ? 'selected' : '' }}>Point</option>
                                        <option value="polyline" {{ old('geometry_type') == 'polyline' ? 'selected' : '' }}>Polyline</option>
                                    </select>
                                </div>

                                <div class="map-container">
                                    <div id="coordinateMap"></div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Koordinat Saat Ini</label>
                                    <div class="input-group mb-2">
                                        <span class="input-group-text">Latitude</span>
                                        <input type="text" class="form-control coordinate-input" id="currentLat" value="0.45" readonly>
                                        <span class="input-group-text">Longitude</span>
                                        <input type="text" class="form-control coordinate-input" id="currentLng" value="101.35" readonly>
                                        <button type="button" class="btn btn-outline-secondary" onclick="useCurrentLocation()">
                                            <i class="fas fa-crosshairs"></i>
                                        </button>
                                    </div>
                                    <div class="form-text">
                                        Klik pada peta untuk memilih koordinat atau gunakan lokasi saat ini
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="geometry" class="form-label">Data Geometry (GeoJSON)</label>
                                    <textarea class="form-control" id="geometry" name="geometry" rows="5" required placeholder='Contoh: {"type": "Point", "coordinates": [101.45, 0.51]}'>{{ old('geometry') }}</textarea>
                                    <div class="form-text">
                                        Format GeoJSON. Untuk Point: {"type": "Point", "coordinates": [lng, lat]}<br>
                                        Untuk Polygon: {"type": "Polygon", "coordinates": [[[lng,lat], [lng,lat], ...]]}
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="autoGenerate" checked>
                                        <label class="form-check-label" for="autoGenerate">
                                            Generate otomatis dari peta
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="{{ route('admin.pemetaan.index') }}" class="btn btn-secondary me-md-2">
                                <i class="fas fa-times me-2"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary" style="background-color: var(--primary-color)">
                                <i class="fas fa-save me-2"></i> Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
<script>
    let coordinateMap;
    let marker;

    function initCoordinateMap() {
    // Set view ke Labuhan Tangga Baru, Rohil
    coordinateMap = L.map('coordinateMap').setView([2.05, 100.80], 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(coordinateMap);

        // Update koordinat default
        updateCoordinates(2.05, 100.80);
        updateMarker(L.latLng(2.05, 100.80));

        // Add click event to map
        coordinateMap.on('click', function(e) {
            updateCoordinates(e.latlng.lat, e.latlng.lng);
            updateMarker(e.latlng);
            generateGeoJSON();
        });
    }

    function updateMarker(latlng) {
        if (marker) {
            coordinateMap.removeLayer(marker);
        }
        marker = L.marker(latlng).addTo(coordinateMap);
    }

    function updateCoordinates(lat, lng) {
        document.getElementById('currentLat').value = lat.toFixed(6);
        document.getElementById('currentLng').value = lng.toFixed(6);
    }

    function useCurrentLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                updateCoordinates(lat, lng);
                coordinateMap.setView([lat, lng], 15);
                updateMarker(L.latLng(lat, lng));
                generateGeoJSON();
            });
        } else {
            alert('Geolocation tidak didukung oleh browser ini.');
        }
    }

    function generateGeoJSON() {
        if (!document.getElementById('autoGenerate').checked) return;

        const geometryType = document.getElementById('geometry_type').value;
        const lat = parseFloat(document.getElementById('currentLat').value);
        const lng = parseFloat(document.getElementById('currentLng').value);

        let geojson;

        if (geometryType === 'point') {
            geojson = {
                type: 'Point',
                coordinates: [lng, lat]
            };
        } else if (geometryType === 'polygon') {
            // Simple polygon around the point
            const offset = 0.01;
            geojson = {
                type: 'Polygon',
                coordinates: [[
                    [lng - offset, lat - offset],
                    [lng + offset, lat - offset],
                    [lng + offset, lat + offset],
                    [lng - offset, lat + offset],
                    [lng - offset, lat - offset]
                ]]
            };
        } else if (geometryType === 'polyline') {
            geojson = {
                type: 'LineString',
                coordinates: [
                    [lng - 0.01, lat - 0.01],
                    [lng + 0.01, lat + 0.01]
                ]
            };
        }

        if (geojson) {
            document.getElementById('geometry').value = JSON.stringify(geojson, null, 2);
        }
    }

    function toggleGeometryInput() {
        generateGeoJSON();
    }

    // Initialize page
    document.addEventListener('DOMContentLoaded', function() {
        initCoordinateMap();

        // Add event listeners
        document.getElementById('autoGenerate').addEventListener('change', generateGeoJSON);
        document.getElementById('geometry_type').addEventListener('change', generateGeoJSON);

        // Generate initial GeoJSON if geometry type is selected
        const geometryType = document.getElementById('geometry_type').value;
        if (geometryType) {
            generateGeoJSON();
        }
    });
</script>
@endsection
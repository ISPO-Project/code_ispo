@extends('layouts.app')

@section('content')
{{-- Menambahkan style agar konsisten dengan desain yang diinginkan --}}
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
        background: linear-gradient(135deg, #f5a623 0%, #c58a20 100%); 
        color: white; 
        padding: 1.5rem; 
    }
    .card-title-pemetaan { 
        font-weight: 600; 
        margin: 0; 
    }
</style>

<div class="container-fluid my-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg">
                <div class="card-header-pemetaan d-flex justify-content-between align-items-center">
                    <h4 class="card-title-pemetaan">
                        <i class="fas fa-pencil-alt me-2"></i> Edit Data Perkebunan: {{ $perkebunan->id_lahan }}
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

                    <form action="{{ route('admin.pemetaan.update', ['pemetaan' => $perkebunan->id]) }}" method="POST">
                        @csrf
                        @method('PUT') {{-- PENTING UNTUK UPDATE --}}

                        <div class="mb-3">
                            <label for="id_lahan" class="form-label fw-bold">ID Lahan</label>
                            <input type="text" class="form-control" id="id_lahan" name="id_lahan" value="{{ old('id_lahan', $perkebunan->id_lahan) }}" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label fw-bold">Deskripsi</label>
                            <input type="text" class="form-control" id="deskripsi" name="deskripsi" value="{{ old('deskripsi', $perkebunan->deskripsi) }}" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="desa" class="form-label fw-bold">Desa</label>
                                <input type="text" class="form-control" id="desa" name="desa" value="{{ old('desa', $perkebunan->desa) }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="kecamatan" class="form-label fw-bold">Kecamatan</label>
                                <input type="text" class="form-control" id="kecamatan" name="kecamatan" value="{{ old('kecamatan', $perkebunan->kecamatan) }}" required>
                            </div>
                        </div>
                         <div class="mb-3">
                             <label for="status_ispo" class="form-label fw-bold">Status ISPO</label>
                             <select class="form-select" id="status_ispo" name="status_ispo" required>
                                 <option value="Lulus" {{ old('status_ispo', $perkebunan->status_ispo) == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                                 <option value="Dalam Proses" {{ old('status_ispo', $perkebunan->status_ispo) == 'Dalam Proses' ? 'selected' : '' }}>Dalam Proses</option>
                                 <option value="Perlu Perbaikan" {{ old('status_ispo', $perkebunan->status_ispo) == 'Perlu Perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                             </select>
                        </div>
                        <div class="mb-3">
                            <label for="tingkat_kesiapan" class="form-label fw-bold">Tingkat Kesiapan</label>
                            <input type="text" class="form-control" id="tingkat_kesiapan" name="tingkat_kesiapan" value="{{ old('tingkat_kesiapan', $perkebunan->tingkat_kesiapan) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="luas_lahan" class="form-label fw-bold">Luas Lahan (ha)</label>
                            <input type="number" step="0.01" class="form-control" id="luas_lahan" name="luas_lahan" value="{{ old('luas_lahan', $perkebunan->luas_lahan) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="geometry_type" class="form-label fw-bold">Tipe Geometri</label>
                            <select class="form-select" id="geometry_type" name="geometry_type" required>
                                <option value="polygon" {{ old('geometry_type', $perkebunan->geometry_type) == 'polygon' ? 'selected' : '' }}>Polygon</option>
                                <option value="point" {{ old('geometry_type', $perkebunan->geometry_type) == 'point' ? 'selected' : '' }}>Point</option>
                                <option value="polyline" {{ old('geometry_type', $perkebunan->geometry_type) == 'polyline' ? 'selected' : '' }}>Polyline</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="geometry" class="form-label fw-bold">Koordinat Geometry (Format GeoJSON)</label>
                            <textarea class="form-control" id="geometry" name="geometry" rows="5" required>{{ old('geometry', json_encode($perkebunan->geometry, JSON_PRETTY_PRINT)) }}</textarea>
                            <div class="form-text">Pastikan format JSON tetap valid saat mengedit.</div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-2"></i> Perbarui Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@extends('layouts.app')

@section('content')
<style>
    :root { --primary-color: #2c7c3d; --card-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); }
    .card { border-radius: 12px; border: none; box-shadow: var(--card-shadow); }
    .card-header-pemetaan { background: linear-gradient(135deg, var(--primary-color) 0%, #1a3e23 100%); color: white; padding: 1.5rem; }
    .card-title-pemetaan { font-weight: 600; margin: 0; }
</style>

<div class="container-fluid my-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg">
                <div class="card-header-pemetaan d-flex justify-content-between align-items-center">
                    <h4 class="card-title-pemetaan">
                        <i class="fas fa-plus-circle me-2"></i> Tambah Kriteria Baru
                    </h4>
                    <a href="{{ route('admin.kriteria.dss') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-2"></i> Kembali
                    </a>
                </div>

                <div class="card-body p-4">
                    <form action="" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="nama_kriteria" class="form-label fw-bold">Nama Kriteria</label>
                            <input type="text" class="form-control" id="nama_kriteria" name="nama_kriteria" required>
                        </div>
                        <div class="mb-3">
                            <label for="bobot" class="form-label fw-bold">Bobot (%)</label>
                            <input type="number" class="form-control" id="bobot" name="bobot" min="1" max="100" required>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label fw-bold">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required></textarea>
                        </div>
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary" style="background-color: var(--primary-color);">
                                <i class="fas fa-save me-2"></i> Simpan Kriteria
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
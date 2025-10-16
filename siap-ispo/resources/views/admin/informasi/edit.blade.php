@extends('layouts.app')

@section('content')
<style>
    :root { --primary-color: #2c7c3d; --card-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); }
    .card { border-radius: 12px; border: none; box-shadow: var(--card-shadow); }
    .card-header-pemetaan { background: linear-gradient(135deg, #f5a623 0%, #c58a20 100%); color: white; padding: 1.5rem; }
    .card-title-pemetaan { font-weight: 600; margin: 0; }
</style>

<div class="container-fluid my-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg">
                <div class="card-header-pemetaan d-flex justify-content-between align-items-center">
                    <h4 class="card-title-pemetaan">
                        <i class="fas fa-pencil-alt me-2"></i> Edit Informasi
                    </h4>
                    <a href="{{ route('admin.informasi.index') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-2"></i> Kembali
                    </a>
                </div>

                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.informasi.update', $informasi->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="judul" class="form-label fw-bold">Judul</label>
                            <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul', $informasi->judul) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="prinsip_ispo" class="form-label fw-bold">Prinsip ISPO (Opsional)</label>
                            <input type="text" class="form-control" id="prinsip_ispo" name="prinsip_ispo" value="{{ old('prinsip_ispo', $informasi->prinsip_ispo) }}">
                        </div>
                        <div class="mb-3">
                            <label for="konten" class="form-label fw-bold">Konten</label>
                            <textarea class="form-control" id="konten" name="konten" rows="10" required>{{ old('konten', $informasi->konten) }}</textarea>
                        </div>
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-2"></i> Perbarui Informasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

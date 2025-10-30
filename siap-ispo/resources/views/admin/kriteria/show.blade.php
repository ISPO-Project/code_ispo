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
    .detail-item {
        margin-bottom: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #eee;
    }
    .detail-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 0.25rem;
    }
    .detail-value {
        color: #666;
    }
</style>

<div class="container-fluid my-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg">
                <div class="card-header-pemetaan d-flex justify-content-between align-items-center">
                    <h4 class="card-title-pemetaan">
                        <i class="fas fa-eye me-2"></i> Detail Kriteria
                    </h4>
                    <a href="{{ route('admin.kriteria.index') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-2"></i> Kembali
                    </a>
                </div>

                <div class="card-body p-4">
                    <div class="detail-item">
                        <div class="detail-label">Nama Kriteria</div>
                        <div class="detail-value fs-5">{{ $kriteria->nama_kriteria }}</div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="detail-label">Indikator</div>
                        <div class="detail-value">{{ $kriteria->indikator }}</div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="detail-label">Bobot</div>
                        <div class="detail-value fs-5 text-primary">{{ number_format($kriteria->bobot, 2) }}%</div>
                    </div>
                    
                    @if($kriteria->deskripsi)
                    <div class="detail-item">
                        <div class="detail-label">Deskripsi</div>
                        <div class="detail-value">{{ $kriteria->deskripsi }}</div>
                    </div>
                    @endif
                    
                    <div class="detail-item">
                        <div class="detail-label">Dibuat Pada</div>
                        <div class="detail-value">{{ $kriteria->created_at->format('d F Y H:i') }}</div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="detail-label">Diperbarui Pada</div>
                        <div class="detail-value">{{ $kriteria->updated_at->format('d F Y H:i') }}</div>
                    </div>
                    
                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('admin.kriteria.edit', $kriteria->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i> Edit
                        </a>
                        <form action="{{ route('admin.kriteria.destroy', $kriteria->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Anda yakin ingin menghapus kriteria ini?')">
                                <i class="fas fa-trash me-2"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
<style>
    :root {
        --primary-color: #2c7c3d;
        --secondary-color: #f5a623;
        --light-bg: #f8fafc;
        --card-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        --hover-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }
    
    body {
        font-family: 'Poppins', sans-serif;
        background-color: var(--light-bg);
    }

    main {
        padding: 4rem 0; /* Menambah padding agar tidak terlalu mepet dengan navbar */
    }

    .card {
        border-radius: 12px;
        transition: all 0.3s ease;
        border: none;
        box-shadow: var(--card-shadow);
        overflow: hidden;
    }
    
    .card:hover {
        transform: translateY(-5px);
        box-shadow: var(--hover-shadow);
    }
    
    .card-header-dashboard {
        background: linear-gradient(135deg, var(--primary-color) 0%, #1a3e23 100%);
        color: white;
        padding: 1.5rem;
        position: relative;
        overflow: hidden;
    }
    
    .card-header-dashboard::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: repeating-linear-gradient(
            45deg,
            transparent,
            transparent 10px,
            rgba(255,255,255,0.1) 10px,
            rgba(255,255,255,0.1) 20px
        );
        animation: shimmer 20s linear infinite;
    }

    @keyframes shimmer {
        0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
        100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
    }

    .card-title-dashboard {
        font-weight: 600;
        margin: 0;
        position: relative;
        z-index: 1;
    }

    .badge-dashboard {
        background-color: var(--secondary-color) !important;
        color: white !important;
        font-weight: 500;
        padding: 0.5rem 1rem;
        border-radius: 10px;
    }
    
    .welcome-section {
        background: #fdfdfd;
        border-bottom: 1px solid #eee;
        padding: 3rem 1.5rem;
        text-align: center;
    }

    .welcome-icon-wrapper {
        width: 100px;
        height: 100px;
        background: var(--primary-color);
        color: white;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 15px rgba(44, 124, 61, 0.3);
    }

    .welcome-text h3 {
        font-weight: 700;
        color: #333;
    }

    .welcome-text p {
        color: #666;
        max-width: 600px;
        margin: 0 auto;
    }

    .btn-dashboard {
        font-weight: 600;
        border-radius: 50px;
        padding: 10px 25px;
        transition: all 0.3s ease;
    }
    
    .btn-dashboard.btn-primary {
        background: var(--primary-color);
        border-color: var(--primary-color);
    }

    .btn-dashboard.btn-primary:hover {
        background: #1a3e23;
        border-color: #1a3e23;
    }

    .btn-dashboard.btn-outline-secondary {
        border-color: #ccc;
        color: #666;
    }

    .btn-dashboard.btn-outline-secondary:hover {
        background: var(--secondary-color);
        color: white;
        border-color: var(--secondary-color);
    }

    .metric-card {
        padding: 1.5rem;
        text-align: center;
    }
    
    .metric-card i {
        font-size: 2rem;
        color: var(--primary-color);
        margin-bottom: 0.5rem;
    }

    .metric-card h4 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.2rem;
    }

    .metric-card p {
        font-size: 0.9rem;
        color: #888;
    }

    .icon-hover-bounce {
        transition: transform 0.3s ease-in-out;
    }

    .icon-hover-bounce:hover {
        animation: bounce 0.5s;
    }

    @keyframes bounce {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-5px);
        }
    }
</style>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card border-0 shadow-lg mb-5">
                <div class="card-header-dashboard text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title-dashboard"><i class="fas fa-tachometer-alt me-2"></i> Dashboard ISPO</h4>
                        <span class="badge badge-dashboard">{{ Auth::user()->name }}</span>
                    </div>
                </div>
                
                <div class="welcome-section">
                    <div class="welcome-icon-wrapper">
                        <i class="fas fa-seedling"></i>
                    </div>
                    <div class="welcome-text">
                        <h3 class="fw-bold mb-3">{{ __('Selamat Datang Kembali!') }}</h3>
                        <p class="text-muted mb-4">{{ __('Anda telah berhasil masuk ke akun Anda.') }}</p>
                    </div>
                    @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show m-4 mt-0 rounded-lg" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif
                </div>

                <!-- Tambahkan bagian konten lain di sini -->
                <div class="card-body p-4">
                    <h5 class="fw-bold text-center mb-4 text-primary">Status Anda</h5>
                    <div class="row text-center">
                        <div class="col-md-4 mb-4">
                            <div class="card p-3 hover-lift">
                                <div class="metric-card">
                                    <i class="fas fa-chart-bar text-primary icon-hover-bounce"></i>
                                    <h4>50</h4>
                                    <p>Permohonan Terdaftar</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="card p-3 hover-lift">
                                <div class="metric-card">
                                    <i class="fas fa-sync-alt text-warning icon-hover-bounce"></i>
                                    <h4>15</h4>
                                    <p>Dalam Proses</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="card p-3 hover-lift">
                                <div class="metric-card">
                                    <i class="fas fa-check-circle text-success icon-hover-bounce"></i>
                                    <h4>35</h4>
                                    <p>Selesai</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <a href="#" class="btn btn-dashboard btn-primary me-2">
                            <i class="fas fa-plus me-2"></i> Buat Permohonan Baru
                        </a>
                        <a href="#" class="btn btn-dashboard btn-outline-secondary">
                            <i class="fas fa-list me-2"></i> Lihat Semua Permohonan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
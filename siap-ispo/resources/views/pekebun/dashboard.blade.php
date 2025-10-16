@extends('layouts.app')

@section('content')
<style>
    :root {
        --primary-color: #2c7c3d;
        --secondary-color: #f5a623;
        --light-bg: #f8fafc;
        --card-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        --hover-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        --text-color: #333;
        --text-muted: #6c757d;
    }
    body {
        font-family: 'Poppins', sans-serif;
        background-color: var(--light-bg);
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
    .card-header-pemetaan {
        background: linear-gradient(135deg, var(--primary-color) 0%, #1a3e23 100%);
        color: white;
        padding: 1.5rem;
        position: relative;
        overflow: hidden;
    }
    .card-header-pemetaan::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: repeating-linear-gradient(45deg, transparent, transparent 10px, rgba(255,255,255,0.1) 10px, rgba(255,255,255,0.1) 20px);
        animation: shimmer 20s linear infinite;
    }
    @keyframes shimmer {
        0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
        100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
    }
    .card-title-pemetaan {
        font-weight: 600;
        margin: 0;
        position: relative;
        z-index: 1;
    }
    .card-header-custom {
        background: white;
        border-bottom: 1px solid #eee;
        font-weight: 600;
        color: var(--primary-color);
        font-size: 1rem;
    }
    .history-item {
        background: var(--light-bg);
        border-left: 4px solid var(--primary-color);
        border-radius: 0 8px 8px 0;
        padding: 15px;
        margin-bottom: 1rem;
        transition: all 0.3s ease;
    }
    .history-item:hover {
        transform: translateX(5px);
        background: #e9ecef;
        cursor: pointer;
    }
    .history-score {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--secondary-color);
    }
    .history-title {
        font-weight: 600;
        color: var(--text-color);
    }
    .history-date {
        font-size: 0.8rem;
        color: var(--text-muted);
    }
    .modal-header {
        background-color: var(--primary-color);
        color: white;
    }
    .modal-header .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
    }
    #modalScore {
        font-size: 3rem;
        font-weight: 700;
        color: var(--secondary-color);
    }
</style>

<div class="container-fluid my-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card border-0 shadow-lg">
                <div class="card-header-pemetaan text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                           <h4 class="card-title-pemetaan">
                                <i class="fas fa-tachometer-alt me-2"></i> Selamat datang, {{ Auth::user()->name }}!
                            </h4>
                        </div>
                        <div class="text-end">
                             <div class="fw-bold fs-5" style="letter-spacing: 1px;">
                                {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                             </div>
                             <div class="small opacity-75">
                                {{ \Carbon\Carbon::now()->translatedFormat('l') }}
                             </div>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-lg-5">
                            <div class="card h-100">
                                <div class="card-header card-header-custom">
                                    <i class="fas fa-chart-line me-2"></i> Grafik Perkembangan Skor
                                </div>
                                <div class="card-body d-flex align-items-center">
                                    <canvas id="progressChart" style="max-height: 400px;"></canvas>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-7">
                            <div class="card h-100">
                                <div class="card-header card-header-custom">
                                    <i class="fas fa-history me-2"></i> Riwayat Penggunaan DSS
                                </div>
                                <div class="card-body" style="max-height: 420px; overflow-y: auto;">
                                    
                                    <div class="history-item d-flex justify-content-between align-items-center" 
                                         data-bs-toggle="modal" data-bs-target="#detailModal"
                                         data-title="Assessment Terbaru"
                                         data-score="70"
                                         data-date="15 November 2024"
                                         data-status="Dianjurkan Sertifikasi"
                                         data-status-class="bg-warning text-dark"
                                         data-recommendation="Kesiapan cukup baik. Beberapa perbaikan kecil diperlukan sebelum mengajukan audit sertifikasi."
                                         data-improvements='[{"kriteria": "Pengelolaan Lingkungan", "status": "Perlu optimalkan pencatatan limbah B3."}, {"kriteria": "Ketenagakerjaan", "status": "Pastikan semua APD tersedia lengkap."}]'>
                                        <div>
                                            <div class="history-score">70</div>
                                            <div class="history-title">Assessment Terbaru</div>
                                            <div class="history-date">15 November 2024</div>
                                        </div>
                                        <span class="badge bg-warning text-dark">Dianjurkan Sertifikasi</span>
                                    </div>

                                    <div class="history-item d-flex justify-content-between align-items-center"
                                         data-bs-toggle="modal" data-bs-target="#detailModal"
                                         data-title="Assessment #7"
                                         data-score="65"
                                         data-date="02 Oktober 2024"
                                         data-status="Perlu Perbaikan"
                                         data-status-class="bg-info"
                                         data-recommendation="Terdapat beberapa aspek legalitas dan budidaya yang belum memenuhi standar. Fokus perbaikan pada area ini."
                                         data-improvements='[{"kriteria": "Legalitas", "status": "Sertifikat HGU dalam proses perpanjangan."}, {"kriteria": "Praktik Budidaya", "status": "Penerapan GAP belum konsisten di semua blok."}]'>
                                        <div>
                                            <div class="history-score">65</div>
                                            <div class="history-title">Assessment #7</div>
                                            <div class="history-date">02 Oktober 2024</div>
                                        </div>
                                        <span class="badge bg-info">Perlu Perbaikan</span>
                                    </div>

                                    <div class="history-item d-flex justify-content-between align-items-center"
                                         data-bs-toggle="modal" data-bs-target="#detailModal"
                                         data-title="Assessment #6"
                                         data-score="62"
                                         data-date="18 September 2024"
                                         data-status="Perlu Perbaikan"
                                         data-status-class="bg-info"
                                         data-recommendation="Fokus pada konsistensi penerapan SOP di lapangan."
                                         data-improvements='[{"kriteria": "Ketenagakerjaan", "status": "Pelatihan penggunaan APD perlu diulang secara berkala."}]'>
                                        <div>
                                            <div class="history-score">62</div>
                                            <div class="history-title">Assessment #6</div>
                                            <div class="history-date">18 September 2024</div>
                                        </div>
                                        <span class="badge bg-info">Perlu Perbaikan</span>
                                    </div>

                                    <div class="history-item d-flex justify-content-between align-items-center"
                                         data-bs-toggle="modal" data-bs-target="#detailModal"
                                         data-title="Assessment #5"
                                         data-score="58"
                                         data-date="11 Agustus 2024"
                                         data-status="Belum Memenuhi"
                                         data-status-class="bg-danger text-white"
                                         data-recommendation="Perbaikan mendasar diperlukan pada aspek legalitas dan pengelolaan limbah."
                                         data-improvements='[{"kriteria": "Legalitas", "status": "Dokumen Izin Usaha Perkebunan (IUP) belum diperbarui."}, {"kriteria": "Lingkungan", "status": "Belum ada TPS Limbah B3 yang memadai."}]'>
                                        <div>
                                            <div class="history-score">58</div>
                                            <div class="history-title">Assessment #5</div>
                                            <div class="history-date">11 Agustus 2024</div>
                                        </div>
                                        <span class="badge bg-danger text-white">Belum Memenuhi</span>
                                    </div>

                                    <div class="history-item d-flex justify-content-between align-items-center"
                                         data-bs-toggle="modal" data-bs-target="#detailModal"
                                         data-title="Assessment #4"
                                         data-score="55"
                                         data-date="25 Juli 2024"
                                         data-status="Belum Memenuhi"
                                         data-status-class="bg-danger text-white"
                                         data-recommendation="Dokumentasi dan pencatatan masih sangat kurang di semua lini."
                                         data-improvements='[{"kriteria": "Dokumentasi", "status": "Banyak catatan panen dan pemupukan yang tidak lengkap."}]'>
                                        <div>
                                            <div class="history-score">55</div>
                                            <div class="history-title">Assessment #4</div>
                                            <div class="history-date">25 Juli 2024</div>
                                        </div>
                                        <span class="badge bg-danger text-white">Belum Memenuhi</span>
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

<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="detailModalLabel">Detail Assessment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row">
            <div class="col-md-4 text-center border-end">
                <h6 class="text-muted">SKOR KESIAPAN</h6>
                <div id="modalScore">0</div>
                <span id="modalStatus" class="badge">Status</span>
            </div>
            <div class="col-md-8">
                <h5 class="fw-bold" id="modalTitle">Nama Assessment</h5>
                <p class="text-muted" id="modalDate">Tanggal</p>
                <hr>
                <h6><i class="fas fa-comment-dots me-2"></i>Rekomendasi</h6>
                <p id="modalRecommendation">Rekomendasi akan muncul di sini.</p>
                
                <h6 class="mt-4"><i class="fas fa-list-check me-2"></i>Poin Perbaikan</h6>
                <ul class="list-group list-group-flush" id="modalImprovements">
                </ul>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('progressChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jul 2024', 'Aug 2024', 'Sep 2024', 'Okt 2024', 'Nov 2024'],
            datasets: [{
                label: 'Skor DSS ISPO',
                data: [55, 58, 62, 65, 70],
                borderColor: 'var(--secondary-color)',
                backgroundColor: 'rgba(245, 166, 35, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: 'var(--secondary-color)',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: false, min: 50, max: 100, grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { callback: (value) => value + '%' } },
                x: { grid: { display: false } }
            }
        }
    });

    const detailModal = document.getElementById('detailModal');
    detailModal.addEventListener('show.bs.modal', event => {
        const item = event.relatedTarget;
        const title = item.getAttribute('data-title');
        const score = item.getAttribute('data-score');
        const date = item.getAttribute('data-date');
        const status = item.getAttribute('data-status');
        const statusClass = item.getAttribute('data-status-class');
        const recommendation = item.getAttribute('data-recommendation');
        const improvements = JSON.parse(item.getAttribute('data-improvements'));
        const modalTitle = detailModal.querySelector('#detailModalLabel');
        const modalScoreEl = detailModal.querySelector('#modalScore');
        const modalStatusEl = detailModal.querySelector('#modalStatus');
        const modalTitleBody = detailModal.querySelector('#modalTitle');
        const modalDateEl = detailModal.querySelector('#modalDate');
        const modalRecommendationEl = detailModal.querySelector('#modalRecommendation');
        const modalImprovementsList = detailModal.querySelector('#modalImprovements');

        modalTitle.textContent = 'Detail ' + title;
        modalScoreEl.textContent = score;
        modalStatusEl.textContent = status;
        modalStatusEl.className = 'badge ' + statusClass;
        modalTitleBody.textContent = title;
        modalDateEl.textContent = date;
        modalRecommendationEl.textContent = recommendation;
        modalImprovementsList.innerHTML = '';

        if (improvements.length > 0) {
            improvements.forEach(imp => {
                const li = document.createElement('li');
                li.className = 'list-group-item';
                li.innerHTML = `<strong>${imp.kriteria}:</strong> ${imp.status}`;
                modalImprovementsList.appendChild(li);
            });
        } else {
            const li = document.createElement('li');
            li.className = 'list-group-item';
            li.textContent = 'Tidak ada poin perbaikan spesifik.';
            modalImprovementsList.appendChild(li);
        }
    });
});
</script>
@endsection
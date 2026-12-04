@extends('layouts.app')

@section('title', 'Dashboard Pimpinan')

@push('styles')
<style>
    .hero-banner {
        /* MENGGUNAKAN GAMBAR GEDUNG LOKAL (pastikan file public/images/gedung.jpg ada) */
        background: linear-gradient(90deg, rgba(255,255,255,0.95) 0%, rgba(255,255,255,0.7) 40%, rgba(255,255,255,0) 100%), 
                    url('{{ asset("images/gedung.jpg") }}') no-repeat center right;
        background-size: cover;
        border-radius: 15px;
        padding: 3rem 2rem;
        margin-bottom: 1.5rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .hero-banner h1 { font-weight: 800; color: #064e3b; }
    
    .stat-card { border-radius: 12px; border: none; box-shadow: 0 4px 10px rgba(0,0,0,0.03); background: white; padding: 20px; height: 100%; }
    .stat-icon { width: 55px; height: 55px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
    .bg-green-light { background-color: #d1fae5; color: #064e3b; }
    .bg-gold-light { background-color: #fef3c7; color: #b45309; }
    .card-chart { border-radius: 12px; border: 1px solid #e5e7eb; box-shadow: 0 2px 4px rgba(0,0,0,0.02); background: white; }
    .table-activity td { vertical-align: middle; font-size: 0.85rem; border-bottom: 1px solid #f3f4f6; padding: 12px 8px; }
    .table-activity tr:last-child td { border-bottom: none; }
    .quick-report-card { border-radius: 12px; padding: 20px; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; text-decoration: none; color: #1e293b; transition: 0.2s; border: 1px solid transparent; }
    .quick-report-card:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
    .qr-green { background-color: #ecfdf5; color: #064e3b; }
    .qr-gold { background-color: #fffbeb; color: #b45309; }
</style>
@endpush

@section('content')
<!-- Hero Banner -->
<div class="hero-banner">
    <h5 class="text-muted mb-1 fw-normal">Selamat Datang,</h5>
    <h1 class="display-5 mb-2">{{ Auth::user()->name }}</h1>
    <p class="mb-0 text-muted fst-italic">Pantau dan akses informasi arsip dengan mudah dan cepat.</p>
</div>

<!-- 4 Kartu Statistik -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon bg-green-light"><i class="bi bi-file-earmark-fill"></i></div>
            <div>
                <p class="text-muted mb-0 small fw-bold">Arsip Total</p>
                <h3 class="fw-bold mb-0">{{ number_format($totalArsip, 0, ',', '.') }}</h3>
                <small class="text-success"><i class="bi bi-arrow-up"></i> +12% dari tahun lalu</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon bg-gold-light"><i class="bi bi-layers-fill"></i></div>
            <div>
                <p class="text-muted mb-0 small fw-bold">Klasifikasi Arsip</p>
                <h3 class="fw-bold mb-0">{{ $totalKlasifikasi }}</h3>
                <small class="text-muted">Kategori</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon bg-green-light"><i class="bi bi-file-earmark-pdf-fill"></i></div>
            <div>
                <p class="text-muted mb-0 small fw-bold">Arsip Digital</p>
                <h3 class="fw-bold mb-0">{{ number_format($totalDigital, 0, ',', '.') }}</h3>
                <small class="text-muted">({{ $totalArsip > 0 ? round(($totalDigital / $totalArsip) * 100) : 0 }}%)</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon bg-gold-light"><i class="bi bi-box-fill"></i></div>
            <div>
                <p class="text-muted mb-0 small fw-bold">Arsip Fisik</p>
                <h3 class="fw-bold mb-0">{{ number_format($totalFisik, 0, ',', '.') }}</h3>
                <small class="text-muted">({{ $totalArsip > 0 ? round(($totalFisik / $totalArsip) * 100) : 0 }}%)</small>
            </div>
        </div>
    </div>
</div>

<!-- Grafik Section -->
<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="card card-chart p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h6 class="fw-bold m-0"><i class="bi bi-bar-chart-fill me-2 text-success"></i>Statistik Arsip per Tahun</h6>
                <select class="form-select form-select-sm w-auto border bg-light">
                    <option>5 Tahun Terakhir</option>
                </select>
            </div>
            <canvas id="barChart" style="max-height: 250px;"></canvas>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card card-chart p-4 h-100">
            <h6 class="fw-bold mb-4"><i class="bi bi-pie-chart-fill me-2 text-success"></i>Kategori Arsip</h6>
            <div class="d-flex justify-content-center align-items-center" style="height: 250px; position: relative;">
                <div style="position: absolute; text-align: center; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                    <h4 class="fw-bold mb-0">{{ number_format($totalArsip, 0, ',', '.') }}</h4>
                    <small class="text-muted" style="font-size: 0.75rem;">Arsip Total</small>
                </div>
                <canvas id="donutChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Aktivitas & Laporan Cepat -->
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card card-chart p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold m-0"><i class="bi bi-clock-history me-2 text-success"></i>Aktivitas Terbaru</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-activity mb-0">
                    <thead class="text-muted small">
                        <tr>
                            <th>Tanggal & Waktu</th>
                            <th>Aktivitas</th>
                            <th>Pengguna</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($aktivitas as $a)
                        <tr>
                            <td class="text-muted">{{ $a->waktu }}</td>
                            <td class="fw-semibold">{{ $a->aksi }}</td>
                            <td>{{ $a->user }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card card-chart p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold m-0"><i class="bi bi-file-earmark-text-fill me-2 text-success"></i>Laporan Cepat</h6>
            </div>
            <div class="row g-3">
                <!-- TOMBOL LAPORAN SUDAH BERFUNGSI -->
                <div class="col-6 col-md-3">
                    <a href="{{ route('pimpinan.laporan') }}" class="quick-report-card qr-green h-100">
                        <i class="bi bi-file-earmark-text fs-2 mb-2"></i>
                        <small class="fw-bold">Laporan<br>Seluruh Arsip</small>
                        <i class="bi bi-arrow-right-circle-fill mt-2 text-success"></i>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="{{ route('pimpinan.laporan') }}" class="quick-report-card qr-gold h-100">
                        <i class="bi bi-calendar-event fs-2 mb-2"></i>
                        <small class="fw-bold">Laporan<br>per Tahun</small>
                        <i class="bi bi-arrow-right-circle-fill mt-2 text-warning"></i>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="{{ route('pimpinan.laporan') }}" class="quick-report-card qr-green h-100">
                        <i class="bi bi-grid fs-2 mb-2"></i>
                        <small class="fw-bold">Laporan<br>per Kategori</small>
                        <i class="bi bi-arrow-right-circle-fill mt-2 text-success"></i>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="{{ route('pimpinan.laporan') }}" class="quick-report-card qr-gold h-100">
                        <i class="bi bi-geo-alt fs-2 mb-2"></i>
                        <small class="fw-bold">Laporan<br>per Lokasi</small>
                        <i class="bi bi-arrow-right-circle-fill mt-2 text-warning"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctxBar = document.getElementById('barChart').getContext('2d');
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartTahun) !!},
                datasets: [
                    { label: 'Digital', data: {!! json_encode($chartDigital) !!}, backgroundColor: '#064e3b', borderRadius: 4, barPercentage: 0.7 },
                    { label: 'Fisik', data: {!! json_encode($chartFisik) !!}, backgroundColor: '#fcd34d', borderRadius: 4, barPercentage: 0.7 }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 8 } } }, scales: { y: { beginAtZero: true, max: 1000, grid: { borderDash: [5, 5] } }, x: { grid: { display: false } } } }
        });

        const ctxDonut = document.getElementById('donutChart').getContext('2d');
        new Chart(ctxDonut, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($kategoriLabels) !!},
                datasets: [{ data: {!! json_encode($kategoriData) !!}, backgroundColor: ['#064e3b', '#34d399', '#fcd34d', '#e5e7eb'], borderWidth: 0, cutout: '80%' }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right', labels: { usePointStyle: true, boxWidth: 8 } } } }
        });
    });
</script>
@endpush
@extends('layouts.app')

@section('title', 'Statistik Pimpinan')

@push('styles')
<style>
    .card-chart { border-radius: 12px; border: 1px solid #e5e7eb; box-shadow: 0 2px 4px rgba(0,0,0,0.02); background: white; }
    .stat-card { border-radius: 12px; border: none; box-shadow: 0 4px 10px rgba(0,0,0,0.03); background: white; padding: 20px; height: 100%; }
    .stat-icon { width: 55px; height: 55px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
    .bg-green-light { background-color: #d1fae5; color: #064e3b; }
    .bg-gold-light { background-color: #fef3c7; color: #b45309; }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark m-0">Statistik & Analisis Arsip</h4>
        <p class="text-muted small m-0">Ringkasan data statistik kearsipan secara keseluruhan.</p>
    </div>
</div>

<!-- 4 Kartu Statistik -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon bg-green-light"><i class="bi bi-file-earmark-fill"></i></div>
            <div>
                <p class="text-muted mb-0 small fw-bold">Total Arsip</p>
                <h3 class="fw-bold mb-0">{{ number_format($totalArsip, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon bg-gold-light"><i class="bi bi-layers-fill"></i></div>
            <div>
                <p class="text-muted mb-0 small fw-bold">Klasifikasi</p>
                <h3 class="fw-bold mb-0">{{ $totalKlasifikasi }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon bg-green-light"><i class="bi bi-file-earmark-pdf-fill"></i></div>
            <div>
                <p class="text-muted mb-0 small fw-bold">Arsip Digital</p>
                <h3 class="fw-bold mb-0">{{ number_format($totalDigital, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon bg-gold-light"><i class="bi bi-box-fill"></i></div>
            <div>
                <p class="text-muted mb-0 small fw-bold">Arsip Fisik</p>
                <h3 class="fw-bold mb-0">{{ number_format($totalFisik, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Grafik Section -->
<div class="row g-4">
    <!-- Grafik Batang (Lebih Besar) -->
    <div class="col-lg-8">
        <div class="card card-chart p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h6 class="fw-bold m-0"><i class="bi bi-bar-chart-fill me-2 text-success"></i>Tren Arsip Digital vs Fisik per Tahun</h6>
            </div>
            <canvas id="barChartLarge" style="max-height: 350px;"></canvas>
        </div>
    </div>
    
    <!-- Grafik Donat (Lebih Besar) -->
    <div class="col-lg-4">
        <div class="card card-chart p-4 h-100">
            <h6 class="fw-bold mb-4"><i class="bi bi-pie-chart-fill me-2 text-success"></i>Proporsi Kategori</h6>
            <div class="d-flex justify-content-center align-items-center" style="height: 300px; position: relative;">
                <div style="position: absolute; text-align: center; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                    <h3 class="fw-bold mb-0">{{ number_format($totalArsip, 0, ',', '.') }}</h3>
                    <small class="text-muted">Total</small>
                </div>
                <canvas id="donutChartLarge"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Grafik Batang Besar
        const ctxBar = document.getElementById('barChartLarge').getContext('2d');
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartTahun) !!},
                datasets: [
                    { label: 'Digital', data: {!! json_encode($chartDigital) !!}, backgroundColor: '#064e3b', borderRadius: 6, barPercentage: 0.7 },
                    { label: 'Fisik', data: {!! json_encode($chartFisik) !!}, backgroundColor: '#fcd34d', borderRadius: 6, barPercentage: 0.7 }
                ]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                plugins: { legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 10, font: {size: 14} } } }, 
                scales: { y: { beginAtZero: true, max: 1000, grid: { borderDash: [5, 5] } }, x: { grid: { display: false } } } 
            }
        });

        // Grafik Donat Besar
        const ctxDonut = document.getElementById('donutChartLarge').getContext('2d');
        new Chart(ctxDonut, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($kategoriLabels) !!},
                datasets: [{ data: {!! json_encode($kategoriData) !!}, backgroundColor: ['#064e3b', '#34d399', '#fcd34d', '#e5e7eb'], borderWidth: 0, cutout: '75%' }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 10, font: {size: 12} } } } 
            }
        });
    });
</script>
@endpush
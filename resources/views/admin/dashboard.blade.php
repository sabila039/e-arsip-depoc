@extends('layouts.app')

@section('title', 'Dashboard Admin')

@push('styles')
<style>
    .welcome-banner {
        background: linear-gradient(90deg, rgba(6, 78, 59, 0.9) 0%, rgba(6, 78, 59, 0.5) 100%), url('https://images.unsplash.com/photo-1568667256549-094345857637?q=80&w=1470&auto=format&fit=crop') no-repeat center right;
        background-size: cover; border-radius: 15px; color: white; padding: 2.5rem 2rem; margin-bottom: 1.5rem;
    }
    .stat-card { border-radius: 12px; border: 1px solid #e5e7eb; box-shadow: 0 2px 4px rgba(0,0,0,0.02); transition: transform 0.2s; background: white; }
    .stat-card:hover { transform: translateY(-3px); box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    .stat-icon { width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
    .bg-emerald-light { background-color: #d1fae5; color: #064e3b; }
    .bg-ivory { background-color: #fef3c7; color: #b45309; }
    .bg-orange-light { background-color: #ffedd5; color: #c2410c; }
    .card-chart { border-radius: 12px; border: 1px solid #e5e7eb; box-shadow: 0 2px 4px rgba(0,0,0,0.02); background: white; }
    .table-custom thead { background-color: #064e3b; color: white; }
    .table-custom thead th { font-weight: 500; font-size: 0.85rem; border: none; padding: 12px; }
    .table-custom tbody td { font-size: 0.85rem; vertical-align: middle; padding: 12px; border-bottom: 1px solid #f3f4f6; }
</style>
@endpush

@section('content')
<!-- Banner -->
<div class="welcome-banner shadow-sm">
    <h4 class="fst-italic mb-1">Selamat Datang,</h4>
    <h1 class="display-5 fw-bold mb-3" style="color: #fcd34d;">{{ Auth::user()->name }}!</h1>
    <p class="mb-0 opacity-75">Kelola arsip dengan lebih mudah, cepat dan terorganisir.</p>
</div>

<!-- 4 Kartu Statistik -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small fw-bold">Total Arsip</p>
                    <h3 class="fw-bold mb-0">{{ number_format($totalArsip ?? 0, 0, ',', '.') }}</h3>
                    <small class="text-success"><i class="bi bi-arrow-up"></i> +12% dari bulan lalu</small>
                </div>
                <div class="stat-icon bg-emerald-light"><i class="bi bi-folder-fill"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small fw-bold">Klasifikasi Arsip</p>
                    <h3 class="fw-bold mb-0">{{ $totalKlasifikasi ?? 0 }}</h3>
                    <small class="text-muted">Kategori</small>
                </div>
                <div class="stat-icon bg-ivory"><i class="bi bi-layers-fill"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small fw-bold">Arsip Digital</p>
                    <h3 class="fw-bold mb-0">{{ number_format($totalDigital ?? 0, 0, ',', '.') }}</h3>
                    <small class="text-muted">({{ $totalArsip > 0 ? round(($totalDigital / $totalArsip) * 100) : 0 }}%)</small>
                </div>
                <div class="stat-icon bg-emerald-light"><i class="bi bi-file-earmark-pdf-fill"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small fw-bold">Arsip Fisik</p>
                    <h3 class="fw-bold mb-0">{{ number_format($totalFisik ?? 0, 0, ',', '.') }}</h3>
                    <small class="text-muted">({{ $totalArsip > 0 ? round(($totalFisik / $totalArsip) * 100) : 0 }}%)</small>
                </div>
                <div class="stat-icon bg-orange-light"><i class="bi bi-box-seam-fill"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Grafik Section -->
<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="card card-chart p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h6 class="fw-bold mb-0"><i class="bi bi-bar-chart-fill me-2 text-success"></i>Grafik Arsip per Tahun</h6>
                <select class="form-select form-select-sm w-auto border-0 bg-light">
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
                    <h4 class="fw-bold mb-0">{{ number_format($totalArsip ?? 0, 0, ',', '.') }}</h4>
                    <small class="text-muted" style="font-size: 0.75rem;">Total Arsip</small>
                </div>
                <canvas id="donutChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Data Arsip Terbaru -->
<div class="row">
    <div class="col-12">
        <div class="card card-chart p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-table me-2 text-success"></i>Data Arsip Terbaru</h6>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.arsip.create') }}" class="btn btn-success btn-sm">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Data
                    </a>
                    <a href="{{ route('admin.arsip.export') }}" class="btn btn-success btn-sm">
                        <i class="bi bi-download me-1"></i> Export Excel
                    </a>
                    <a href="{{ route('admin.import_export') }}" class="btn btn-success btn-sm">
                        <i class="bi bi-upload me-1"></i> Import Excel
                    </a>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover table-custom align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Arsip</th>
                            <th>Nama Arsip</th>
                            <th>Tahun</th>
                            <th>Klasifikasi</th>
                            <th>Lokasi Penyimpanan</th>
                            <th>Dokumen</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($arsips as $index => $a)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $a->nomor_arsip }}</td>
                            <td>{{ $a->judul_arsip }}</td>
                            <td>{{ \Carbon\Carbon::parse($a->created_at)->format('Y') }}</td>
                            <td>
                                <span class="badge bg-success">{{ $a->klasifikasi->name ?? $a->klasifikasi->nama ?? '-' }}</span>
                            </td>
                            <td>{{ $a->lokasi->name ?? $a->lokasi->nama ?? '-' }}</td>
                            <td>
                                @if($a->file_arsip)
                                    <a href="{{ asset('storage/arsip/' . $a->file_arsip) }}" target="_blank">
                                        <i class="bi bi-file-pdf text-danger fs-5"></i>
                                    </a>
                                @else
                                    <i class="bi bi-file-earmark text-muted fs-5"></i>
                                @endif
                            </td>
                            <td>
                                <!-- RUTE YANG SUDAH DIPERBAIKI -->
                                <a href="{{ route('arsip.show', $a->id) }}" class="btn btn-sm btn-light text-success" title="Detail"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.arsip.edit', $a->id) }}" class="btn btn-sm btn-light text-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.arsip.destroy', $a->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus arsip ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light text-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada data arsip yang tersimpan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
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
                labels: ['2020', '2021', '2022', '2023', '2024'],
                datasets: [
                    { label: 'Digital', data: [520, 610, 680, 730, 780], backgroundColor: '#064e3b', borderRadius: 4, barPercentage: 0.7 },
                    { label: 'Fisik', data: [420, 480, 520, 550, 470], backgroundColor: '#fcd34d', borderRadius: 4, barPercentage: 0.7 }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 8 } } }, scales: { y: { beginAtZero: true, max: 1000, grid: { borderDash: [5, 5] } }, x: { grid: { display: false } } } }
        });

        const ctxDonut = document.getElementById('donutChart').getContext('2d');
        new Chart(ctxDonut, {
            type: 'doughnut',
            data: {
                labels: ['Pemerintahan', 'Sejarah', 'Umum', 'Lainnya'],
                datasets: [{ data: [35, 30, 25, 10], backgroundColor: ['#064e3b', '#34d399', '#fcd34d', '#e5e7eb'], borderWidth: 0, cutout: '80%' }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right', labels: { usePointStyle: true, boxWidth: 8 } } } }
        });
    });
</script>
@endpush
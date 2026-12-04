@extends('layouts.app')

@section('title', 'Dashboard Pengguna')

@push('styles')
<style>
    .hero-banner {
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
    .bg-blue-light { background-color: #e0f2fe; color: #0284c7; }
    .card-chart { border-radius: 12px; border: 1px solid #e5e7eb; box-shadow: 0 2px 4px rgba(0,0,0,0.02); background: white; }
</style>
@endpush

@section('content')
<!-- Hero Banner -->
<div class="hero-banner">
    <h5 class="text-muted mb-1 fw-normal">Selamat Datang,</h5>
    <h1 class="display-5 mb-2">{{ Auth::user()->name }}</h1>
    <p class="mb-0 text-muted fst-italic">Silakan unggah dokumen arsip Anda atau lihat daftar arsip instansi.</p>
</div>

<!-- 2 Kartu Statistik Ringkas -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon bg-green-light"><i class="bi bi-file-earmark-fill"></i></div>
            <div>
                <p class="text-muted mb-0 small fw-bold">Total Arsip Instansi</p>
                <h3 class="fw-bold mb-0">{{ number_format($totalArsip, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon bg-blue-light"><i class="bi bi-person-fill-check"></i></div>
            <div>
                <p class="text-muted mb-0 small fw-bold">Arsip yang Saya Unggah</p>
                <h3 class="fw-bold mb-0">{{ number_format($arsipSaya, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Arsip Terbaru -->
<div class="row">
    <div class="col-12">
        <div class="card card-chart p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-table me-2 text-success"></i>Arsip Terbaru Instansi</h6>
                <a href="{{ route('pengguna.arsip.create') }}" class="btn btn-success btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Unggah Arsip Baru
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nomor Arsip</th>
                            <th>Judul Arsip</th>
                            <th>Klasifikasi</th>
                            <th>Lokasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($arsips as $index => $a)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $a->nomor_arsip }}</td>
                            <td>{{ $a->judul_arsip }}</td>
                            <td>{{ $a->klasifikasi->name ?? $a->klasifikasi->nama ?? '-' }}</td>
                            <td>{{ $a->lokasi->name ?? $a->lokasi->nama ?? '-' }}</td>
                            <td>
                                <!-- PERUBAHAN RUTE: DARI admin.arsip.show MENJADI arsip.show -->
                                <a href="{{ route('arsip.show', $a->id) }}" class="btn btn-sm btn-light text-success" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data arsip.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
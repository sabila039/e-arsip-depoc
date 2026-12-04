@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <h4 class="fw-bold text-dark mb-4">Laporan Data Arsip</h4>

    <!-- Filter Form Dinamis -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <!-- Action form menyesuaikan role -->
            <form action="{{ Auth::user()->role === 'pimpinan' ? route('pimpinan.laporan') : route('admin.laporan') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Klasifikasi</label>
                    <select name="klasifikasi_id" class="form-select">
                        <option value="">Semua Klasifikasi</option>
                        @foreach($klasifikasis as $k)
                            <option value="{{ $k->id }}" {{ request('klasifikasi_id') == $k->id ? 'selected' : '' }}>{{ $k->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-emerald w-100"><i class="fas fa-filter me-2"></i> Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold m-0">Preview Data</h5>
                
                <!-- Tombol Cetak Dinamis -->
                @if(Auth::user()->role === 'pimpinan')
                    <a href="{{ route('pimpinan.laporan.cetak') }}?start_date={{ request('start_date') }}&end_date={{ request('end_date') }}&klasifikasi_id={{ request('klasifikasi_id') }}" target="_blank" class="btn btn-success">
                        <i class="fas fa-print me-2"></i> Cetak Laporan (PDF)
                    </a>
                @else
                    <a href="{{ route('admin.laporan.cetak') }}?start_date={{ request('start_date') }}&end_date={{ request('end_date') }}&klasifikasi_id={{ request('klasifikasi_id') }}" target="_blank" class="btn btn-success">
                        <i class="fas fa-print me-2"></i> Cetak Laporan (PDF)
                    </a>
                @endif
            </div>
            
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nomor Arsip</th>
                            <th>Judul Arsip</th>
                            <th>Klasifikasi</th>
                            <th>Lokasi</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($arsips as $index => $a)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $a->nomor_arsip }}</td>
                            <td>{{ $a->judul_arsip }}</td>
                            <!-- Perbaikan pemanggilan nama kolom relasi -->
                            <td>{{ $a->klasifikasi->name ?? '-' }}</td>
                            <td>{{ $a->lokasi->name ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($a->created_at)->format('d-m-Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Tidak ada data arsip yang ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
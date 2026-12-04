@extends('layouts.app')

@section('title', 'Data Arsip')

@push('styles')
<style>
    /* Styling Khusus Tabel Arsip */
    .table-rapi {
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        overflow: hidden;
    }
    .table-rapi thead {
        background-color: #064e3b; /* Hijau Emerald Gelap */
        color: #ffffff;
    }
    .table-rapi th {
        padding: 12px 15px;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }
    .table-rapi td {
        padding: 12px 15px;
        font-size: 0.9rem;
        vertical-align: middle;
        border-bottom: 1px solid #e5e7eb;
        color: #374151;
    }
    .table-rapi tbody tr:hover {
        background-color: #f3f4f6; /* Efek hover abu muda */
    }
    .table-rapi tbody tr:last-child td {
        border-bottom: none;
    }
    .kolom-nama {
        max-width: 500px;
        white-space: normal;
        line-height: 1.5;
    }
</style>
@endpush

@section('content')
    <div class="card stat-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0 text-success"><i class="bi bi-table me-2"></i>Daftar Arsip Statis</h5>
            <a href="#" class="btn btn-success btn-sm px-3 rounded-pill"><i class="bi bi-plus-lg me-1"></i> Tambah Data</a>
        </div>
        
        <div class="table-responsive">
            <table class="table-rapi">
                <thead>
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="12%">Kode Arsip</th>
                        <th width="45%">Nama Arsip</th>
                        <th width="10%" class="text-center">Tahun</th>
                        <th width="15%">Keterangan</th>
                        <th width="13%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($arsips as $index => $arsip)
                        <tr>
                            <!-- Rumus nomor agar berlanjut antar halaman -->
                            <td class="text-center fw-bold">{{ $arsips->firstItem() + $index }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $arsip->kode_arsip }}</span></td>
                            <td class="kolom-nama">{{ $arsip->nama_arsip }}</td>
                            <td class="text-center">{{ $arsip->tahun }}</td>
                            <td>{{ $arsip->keterangan }}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-success rounded-circle me-1" title="Lihat"><i class="bi bi-eye"></i></button>
                                <button class="btn btn-sm btn-outline-warning rounded-circle me-1" title="Edit"><i class="bi bi-pencil"></i></button>
                                <button class="btn btn-sm btn-outline-danger rounded-circle" title="Hapus"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data arsip di database.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Tombol Navigasi Halaman (Pagination) -->
        <div class="d-flex justify-content-between align-items-center mt-4">
            <small class="text-muted">
                Menampilkan {{ $arsips->firstItem() ?? 0 }} - {{ $arsips->lastItem() ?? 0 }} dari {{ $arsips->total() }} data
            </small>
            <div>
                {{ $arsips->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
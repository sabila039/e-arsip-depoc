@extends('layouts.app')

@section('content')
<style>
    /* Banner Header */
    .banner-header { background: linear-gradient(120deg, #e6f7f2 0%, #c3ece0 100%); border-radius: 16px; padding: 24px 30px; display: flex; align-items: center; margin-bottom: 24px; border: 1px solid #b2dfdb; }
    .banner-icon { background: linear-gradient(135deg, #0f766e, #14b8a6); color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; margin-right: 20px; box-shadow: 0 4px 10px rgba(20, 184, 166, 0.3); flex-shrink: 0; }
    
    /* Toolbar (Tombol Tambah) */
    .toolbar-wrapper { display: flex; justify-content: flex-end; margin-bottom: 24px; }
    .btn-tambah { background-color: #0f766e; color: white; border-radius: 50px !important; padding: 10px 30px; font-weight: 600; white-space: nowrap; box-shadow: 0 4px 10px rgba(15, 118, 110, 0.3); display: flex; align-items: center; justify-content: center; }
    .btn-tambah:hover { background-color: #115e59; color: white; }

    /* Table Styling */
    .table-custom { border-collapse: separate; border-spacing: 0; width: 100%; }
    .table-custom thead th { background-color: #0f766e; color: white; font-weight: 500; padding: 15px; border: none; }
    .table-custom thead th:first-child { border-top-left-radius: 12px; }
    .table-custom thead th:last-child { border-top-right-radius: 12px; }
    .table-custom tbody td { padding: 15px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }
    
    /* Badge Styling */
    .badge-kode { background-color: #64748b; color: white; padding: 6px 12px; border-radius: 20px; font-weight: 500; white-space: nowrap; }
    
    /* Aksi Buttons */
    .action-buttons { display: flex; justify-content: center; gap: 5px; }
    .btn-action-icon { width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; text-decoration: none; transition: 0.2s; border: 1.5px solid transparent; background: transparent; padding: 0; }
    .btn-edit { color: #f59e0b; border-color: #f59e0b; } .btn-edit:hover { background: #f59e0b; color: white; }
    .btn-hapus { color: #ef4444; border-color: #ef4444; } .btn-hapus:hover { background: #ef4444; color: white; }
</style>

<div class="container-fluid px-0">
    <!-- Banner Header -->
    <div class="banner-header">
        <div class="banner-icon"><i class="bi bi-geo-alt-fill"></i></div>
        <div>
            <h3 class="fw-bold text-dark m-0">Lokasi Penyimpanan</h3>
            <p class="text-muted m-0">Kelola lokasi penyimpanan arsip dengan mudah dan terstruktur</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Tombol Tambah -->
    <div class="toolbar-wrapper">
        <button type="button" class="btn btn-tambah" data-bs-toggle="modal" data-bs-target="#modalTambahLokasi">
            <i class="bi bi-plus-lg me-2"></i> Tambah Lokasi
        </button>
    </div>

    <!-- Tabel Data -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="20%">Kode Lokasi</th>
                            <th width="45%">Nama Ruang / Rak</th>
                            <th width="15%">Rak</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lokasis as $index => $l)
                        <tr>
                            <td class="text-center fw-semibold">{{ $index + 1 }}</td>
                            <td><span class="badge-kode">{{ $l->kode }}</span></td>
                            <td class="fw-semibold text-dark">{{ $l->nama }}</td>
                            <td>{{ $l->rak }}</td>
                            <td class="text-center">
                                <div class="action-buttons">
                                    <button type="button" class="btn-action-icon btn-edit" data-bs-toggle="modal" data-bs-target="#modalEditLokasi{{ $l->id }}" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('admin.lokasi.destroy', $l->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-action-icon btn-hapus" title="Hapus"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- MODAL EDIT -->
                        <div class="modal fade" id="modalEditLokasi{{ $l->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header bg-warning text-dark border-0">
                                        <h5 class="modal-title fw-bold">Edit Lokasi</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('admin.lokasi.update', $l->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <div class="modal-body p-4">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Kode Lokasi</label>
                                                <input type="text" name="kode" class="form-control" value="{{ $l->kode }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Nama Ruang / Rak</label>
                                                <input type="text" name="nama" class="form-control" value="{{ $l->nama }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Rak</label>
                                                <input type="text" name="rak" class="form-control" value="{{ $l->rak }}" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-warning fw-bold">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-5"><i class="bi bi-folder-x fs-1 mb-3 d-block text-secondary opacity-50"></i>Belum ada data lokasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambahLokasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-emerald text-white border-0">
                <h5 class="modal-title fw-bold">Tambah Lokasi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.lokasi.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode Lokasi</label>
                        <input type="text" name="kode" class="form-control" placeholder="Contoh: SEJ-08" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Ruang / Rak</label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Depo C - Rak Sejarah 08" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Rak</label>
                        <input type="text" name="rak" class="form-control" placeholder="Contoh: 08" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-emerald fw-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
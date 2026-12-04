@extends('layouts.app')

@section('content')
<style>
    /* CSS DIPERBARUI: Header tabel jadi hijau */
    .table-custom th { background-color: #0f766e !important; color: white !important; font-weight: 500; border: none; padding: 15px; text-align: left; }
    .table-custom td { vertical-align: middle; padding: 15px; border-bottom: 1px solid #e2e8f0; }
    .btn-aksi-edit { background-color: #f97316; color: white; border: none; border-radius: 5px; padding: 5px 10px; }
    .btn-aksi-hapus { background-color: #94a3b8; color: white; border: none; border-radius: 5px; padding: 5px 10px; }
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1 text-dark">Master Data Arsip</h3>
            <p class="text-muted m-0">Kelola data Ruang, Klasifikasi, dan Box Arsip</p>
        </div>
        <div>
            <button class="btn btn-secondary me-2" data-bs-toggle="modal" data-bs-target="#modalTambahKlasifikasi">
                <i class="bi bi-plus-lg"></i> Tambah Klasifikasi
            </button>
            <button class="btn btn-success" style="background-color: #0f766e;" data-bs-toggle="modal" data-bs-target="#modalTambahLokasi">
                <i class="bi bi-plus-lg"></i> Tambah Ruang / Box
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th class="rounded-start">No.</th> <!-- SUDAH DIPERBAIKI DARI "Tidak" -->
                            <th>Kode</th>
                            <th>Nama Ruang</th>
                            <th>Nama Klasifikasi</th>
                            <th>Nama Barang / Kotak</th>
                            <th class="rounded-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lokasis as $index => $l)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $l->kode }}</td>
                            <td>{{ $l->nama }}</td>
                            <td>{{ $l->klasifikasi->nama ?? $l->klasifikasi->name ?? '-' }}</td>
                            <td>{{ $l->box ?? '-' }}</td>
                            <td>
                                <button class="btn-aksi-edit" data-bs-toggle="modal" data-bs-target="#modalEditLokasi{{ $l->id }}">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <form action="{{ route('admin.lokasi.destroy', $l->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-aksi-hapus"><i class="bi bi-trash-fill"></i></button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal Edit Lokasi -->
                        <div class="modal fade" id="modalEditLokasi{{ $l->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('admin.lokasi.update', $l->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Edit Ruang / Box</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Kode</label>
                                                <input type="text" name="kode" class="form-control" value="{{ $l->kode }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Nama Ruang</label>
                                                <input type="text" name="nama" class="form-control" value="{{ $l->nama }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Klasifikasi</label>
                                                <select name="klasifikasi_id" class="form-select" required>
                                                    <option value="">-- Pilih Klasifikasi --</option>
                                                    @foreach($klasifikasis as $k)
                                                        <option value="{{ $k->id }}" {{ $l->klasifikasi_id == $k->id ? 'selected' : '' }}>{{ $k->nama ?? $k->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Nama Barang / Box</label>
                                                <input type="text" name="box" class="form-control" value="{{ $l->box }}">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-success" style="background-color: #0f766e;">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ================= MODAL TAMBAH LOKASI (RUANG/BOX) ================= -->
<div class="modal fade" id="modalTambahLokasi" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.lokasi.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Ruang / Box Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode</label>
                        <input type="text" name="kode" class="form-control" placeholder="Contoh: SEJ-01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Ruang</label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Depo C - Rak 01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Klasifikasi</label>
                        <select name="klasifikasi_id" class="form-select" required>
                            <option value="">-- Pilih Klasifikasi --</option>
                            @foreach($klasifikasis as $k)
                                <option value="{{ $k->id }}">{{ $k->nama ?? $k->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Barang / Box</label>
                        <input type="text" name="box" class="form-control" placeholder="Contoh: Box 01">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success" style="background-color: #0f766e;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= MODAL TAMBAH KLASIFIKASI ================= -->
<div class="modal fade" id="modalTambahKlasifikasi" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.klasifikasi.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Klasifikasi Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode</label>
                        <input type="text" name="kode" class="form-control" placeholder="Contoh: PEM, SEJ" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Klasifikasi</label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Pemerintahan" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success" style="background-color: #0f766e;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
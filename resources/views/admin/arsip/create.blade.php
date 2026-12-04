@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark m-0">Tambah Arsip Digital</h4>
    <a href="{{ Auth::user()->role === 'admin' ? route('admin.arsip') : route('pengguna.arsip') }}" class="btn btn-secondary">Kembali</a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <form action="{{ Auth::user()->role === 'admin' ? route('admin.arsip.store') : route('pengguna.arsip.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Judul Arsip</label>
                    <input type="text" name="judul_arsip" class="form-control" value="{{ old('judul_arsip') }}" required placeholder="Contoh: Surat Undangan Rapat">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nomor Arsip</label>
                    <input type="text" name="nomor_arsip" class="form-control" value="{{ old('nomor_arsip') }}" required placeholder="Contoh: 005/UND/2024">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tingkat Perkembangan</label>
                    <select name="tingkat_perkembangan" class="form-select" required>
                        <option value="Asli" {{ old('tingkat_perkembangan') == 'Asli' ? 'selected' : '' }}>Asli</option>
                        <option value="Copy" {{ old('tingkat_perkembangan') == 'Copy' ? 'selected' : '' }}>Copy</option>
                        <option value="Asli dan Copy" {{ old('tingkat_perkembangan') == 'Asli dan Copy' ? 'selected' : '' }}>Asli dan Copy</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Klasifikasi</label>
                    <select name="klasifikasi_id" class="form-select" required>
                        <option value="">-- Pilih Klasifikasi --</option>
                        @foreach($klasifikasis as $k)
                            <option value="{{ $k->id }}" {{ old('klasifikasi_id') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama ?? $k->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Lokasi Penyimpanan</label>
                    <select name="lokasi_id" class="form-select" required>
                        <option value="">-- Pilih Lokasi --</option>
                        @foreach($lokasis as $l)
                            <option value="{{ $l->id }}" {{ old('lokasi_id') == $l->id ? 'selected' : '' }}>
                                {{ $l->nama ?? $l->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-6 mb-4">
                    <label class="form-label fw-semibold">File Arsip (Dokumen / Foto / Video)</label>
                    <input type="file" name="files[]" class="form-control" multiple required>
                    <small class="text-muted">Bisa pilih lebih dari 1 file. Maksimal 200MB per file.</small>
                </div>
            </div>
            <button type="submit" class="btn btn-success px-4" style="background-color: #0f766e;"><i class="bi bi-upload me-2"></i> Unggah Arsip</button>
        </form>
    </div>
</div>
@endsection
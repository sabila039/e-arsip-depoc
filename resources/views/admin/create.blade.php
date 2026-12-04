@extends('layouts.app')

@section('title', 'Tambah Arsip Digital')

@section('content')
<div class="page-card">
    <div class="page-head">
        <div class="page-head-left">
            <div class="page-icon"><i class="bi bi-file-earmark-plus-fill"></i></div>
            <div>
                <h1 class="page-title" style="font-size:1.5rem;">Tambah Arsip Digital</h1>
                <p class="page-sub">Tambahkan arsip baru ke dalam sistem</p>
            </div>
        </div>
        <a href="{{ route('admin.arsip') }}" class="btn-back"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-4">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.arsip.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            <div class="col-md-6">
                <label class="form-label-x">Judul Arsip</label>
                <div class="field-x">
                    <i class="bi bi-file-earmark-text lead-icon"></i>
                    <input type="text" name="judul_arsip" class="form-control" value="{{ old('judul_arsip') }}" required placeholder="Contoh: Surat Undangan Rapat">
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label-x">Nomor Arsip</label>
                <div class="field-x">
                    <i class="bi bi-hash lead-icon"></i>
                    <input type="text" name="nomor_arsip" class="form-control" value="{{ old('nomor_arsip') }}" required placeholder="Contoh: 005/UND/2024">
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label-x">Tingkat Perkembangan</label>
                <div class="field-x">
                    <i class="bi bi-layers lead-icon"></i>
                    <select name="tingkat_perkembangan" class="form-select" required>
                        <option value="Asli" {{ old('tingkat_perkembangan') == 'Asli' ? 'selected' : '' }}>Asli</option>
                        <option value="Copy" {{ old('tingkat_perkembangan') == 'Copy' ? 'selected' : '' }}>Copy</option>
                        <option value="Asli dan Copy" {{ old('tingkat_perkembangan') == 'Asli dan Copy' ? 'selected' : '' }}>Asli dan Copy</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label-x">Klasifikasi</label>
                <div class="field-x">
                    <i class="bi bi-tags lead-icon"></i>
                    <select name="klasifikasi_id" class="form-select" required>
                        <option value="">Pilih Klasifikasi</option>
                        @foreach($klasifikasis as $k)
                            <option value="{{ $k->id }}" {{ old('klasifikasi_id') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_klasifikasi ?? $k->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label-x">Lokasi Penyimpanan</label>
                <div class="field-x">
                    <i class="bi bi-geo-alt lead-icon"></i>
                    <select name="lokasi_id" class="form-select" required>
                        <option value="">Pilih Lokasi</option>
                        @foreach($lokasis as $l)
                            <option value="{{ $l->id }}" {{ old('lokasi_id') == $l->id ? 'selected' : '' }}>
                                {{ $l->nama_lokasi ?? $l->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label-x">File Dokumen (PDF/Gambar)</label>
                <div class="upload-box">
                    <input type="file" name="file_arsip" class="form-control" required>
                    <small>Format: PDF, JPG, PNG. Maksimal 10MB.</small>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn-emerald" style="min-width: 340px;">
                <i class="bi bi-save2"></i> Simpan Arsip
            </button>
        </div>
    </form>
</div>
@endsection
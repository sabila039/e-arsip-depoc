@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark m-0">Edit Arsip Digital</h4>
    <a href="{{ route('admin.arsip') }}" class="btn btn-secondary">Kembali</a>
</div>

@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <form action="{{ route('admin.arsip.update', $arsip->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Judul Arsip</label>
                    <input type="text" name="judul_arsip" class="form-control" value="{{ $arsip->judul_arsip }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nomor Arsip</label>
                    <input type="text" name="nomor_arsip" class="form-control" value="{{ $arsip->nomor_arsip }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Klasifikasi</label>
                    <select name="klasifikasi_id" class="form-select" required>
                        @foreach($klasifikasis as $k)
                            <option value="{{ $k->id }}" {{ $arsip->klasifikasi_id == $k->id ? 'selected' : '' }}>{{ $k->nama ?? $k->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Lokasi Penyimpanan</label>
                    <select name="lokasi_id" class="form-select" required>
                        @foreach($lokasis as $l)
                            <option value="{{ $l->id }}" {{ $arsip->lokasi_id == $l->id ? 'selected' : '' }}>{{ $l->nama ?? $l->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tingkat Perkembangan</label>
                    <select name="tingkat_perkembangan" class="form-select" required>
                        <option value="Asli" {{ ($arsip->tingkat_perkembangan ?? 'Asli') == 'Asli' ? 'selected' : '' }}>Asli</option>
                        <option value="Copy" {{ ($arsip->tingkat_perkembangan ?? 'Asli') == 'Copy' ? 'selected' : '' }}>Copy</option>
                    </select>
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label fw-semibold">Ganti File (Opsional)</label>
                    <input type="file" name="file_arsip" class="form-control">
                </div>
            </div>
            <button type="submit" class="btn btn-emerald px-4">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection
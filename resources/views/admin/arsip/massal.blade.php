@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark m-0">Unggah File Massal</h4>
    <a href="{{ route('admin.arsip') }}" class="btn btn-secondary">Kembali</a>
</div>

@if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
@if(session('tidak_cocok'))
    <div class="alert alert-warning">
        <strong>File berikut tidak cocok dengan data manapun:</strong>
        <ul class="mb-0">@foreach(session('tidak_cocok') as $n)<li>{{ $n }}</li>@endforeach</ul>
    </div>
@endif
@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <p class="text-muted">Pilih banyak file (dokumen/foto/video) sekaligus. Sistem mencocokkan <strong>nama file</strong> dengan kolom <code>nama_file</code> dari data Excel pegawai, lalu melampirkannya ke arsip yang sesuai.</p>
        <form action="{{ route('admin.arsip.massal.proses') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" name="files[]" class="form-control mb-3" multiple required>
            <button class="btn btn-emerald px-4"><i class="bi bi-cloud-upload me-2"></i>Unggah & Cocokkan</button>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <h6 class="fw-bold">Arsip yang masih menunggu file ({{ $belumAdaFile->count() }})</h6>
        <div class="table-responsive">
            <table class="table table-sm">
                <thead><tr><th>Nomor</th><th>Judul</th><th>Nama File yang Dicari</th></tr></thead>
                <tbody>
                @forelse($belumAdaFile as $a)
                    <tr><td>{{ $a->nomor_arsip }}</td><td>{{ $a->judul_arsip }}</td><td><code>{{ $a->nama_file_import }}</code></td></tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted">Semua arsip sudah memiliki file.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
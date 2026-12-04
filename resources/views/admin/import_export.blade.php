@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4 class="fw-bold mb-4">Import / Export Data Arsip</h4>
    
    <div class="row g-4">
        <!-- Card Export Excel -->
        <div class="col-md-4">
            <div class="card p-4 shadow-sm border-0 h-100">
                <h5 class="fw-bold text-success"><i class="fas fa-file-excel me-2"></i> Export Excel</h5>
                <p class="text-muted small">Unduh semua data arsip ke dalam format file Excel (.xlsx).</p>
                <a href="{{ route('admin.arsip.export') }}" class="btn btn-success mt-auto">Download Excel</a>
            </div>
        </div>

        <!-- Card Export PDF -->
        <div class="col-md-4">
            <div class="card p-4 shadow-sm border-0 h-100">
                <h5 class="fw-bold text-danger"><i class="fas fa-file-pdf me-2"></i> Export PDF</h5>
                <p class="text-muted small">Cetak semua data arsip ke dalam format PDF (siap cetak).</p>
                <a href="{{ route('admin.arsip.cetak_pdf') }}" target="_blank" class="btn btn-danger mt-auto">Cetak PDF</a>
            </div>
        </div>

        <!-- Card Import Excel -->
        <div class="col-md-4">
            <div class="card p-4 shadow-sm border-0 h-100">
                <h5 class="fw-bold text-primary"><i class="fas fa-file-import me-2"></i> Import Excel</h5>
                <p class="text-muted small">Unggah data arsip secara massal menggunakan file Excel.</p>
                <form action="{{ route('admin.arsip.import') }}" method="POST" enctype="multipart/form-data" class="mt-auto">
                    @csrf
                    <input type="file" name="file_excel" class="form-control mb-3" required accept=".xlsx, .xls, .csv">
                    <button type="submit" class="btn btn-primary w-100">Mulai Import</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
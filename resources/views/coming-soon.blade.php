@extends('layouts.app')

@section('title', $title ?? 'Segera Hadir')

@section('content')
<div class="d-flex flex-column justify-content-center align-items-center" style="min-height: 60vh;">
    <div class="text-center">
        <div class="mb-4">
            <i class="bi bi-tools text-success" style="font-size: 5rem;"></i>
        </div>
        <h2 class="fw-bold text-dark mb-2">{{ $title ?? 'Halaman Ini' }}</h2>
        <p class="text-muted mb-4">Halaman ini sedang dalam tahap pengembangan oleh tim IT. Silakan kembali lagi nanti.</p>
        <a href="{{ url()->previous() }}" class="btn btn-outline-success px-4 py-2 rounded-pill">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Halaman Sebelumnya
        </a>
    </div>
</div>
@endsection
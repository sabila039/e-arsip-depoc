@extends('layouts.app')

@section('content')
<style>
    .text-teal { color: #0f766e; }
    .bg-teal { background-color: #0f766e; color: white; }
    .btn-tambah { background-color: #0f766e; color: white; border-radius: 8px; font-weight: 500; transition: 0.3s;}
    .btn-tambah:hover { background-color: #115e59; color: white; }

    .custom-tabs { border-bottom: none; gap: 10px; }
    .custom-tabs .nav-link {
        border: none;
        color: #64748b;
        background-color: #f1f5f9;
        border-radius: 8px 8px 0 0;
        font-weight: 600;
        padding: 12px 30px;
        transition: 0.2s;
    }
    .custom-tabs .nav-link:hover { background-color: #e2e8f0; }
    .custom-tabs .nav-link.active { background-color: #0f766e; color: white; }

    .table-custom th { background-color: #0f766e; color: white; font-weight: 500; border: none; padding: 15px; }
    .table-custom td { vertical-align: middle; padding: 15px; border-bottom: 1px solid #e2e8f0; }
    
    .badge-dokumen { background-color: #e0f2fe; color: #0284c7; font-weight: 600;}
    .badge-foto { background-color: #dcfce7; color: #16a34a; font-weight: 600;}
    .badge-video { background-color: #f3e8ff; color: #9333ea; font-weight: 600;}

    .btn-aksi { width: 34px; height: 34px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px; color: white; border: none; transition: 0.2s;}
    .btn-aksi:hover { opacity: 0.8; color: white; transform: translateY(-2px);}
    .btn-lihat { background-color: #0f766e; }
    .btn-unduh { background-color: #3b82f6; }
    .btn-edit { background-color: #f59e0b; }
    .btn-hapus { background-color: #ef4444; }

    .info-box { background-color: #ecfdf5; border: 1px solid #d1fae5; }
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1 d-flex align-items-center text-dark">
                <i class="bi bi-folder-fill text-teal me-2"></i> Data Arsip
            </h3>
            <p class="text-muted m-0">Kelola arsip statis dengan mudah dan terstruktur</p>
        </div>
        @if(Auth::user()->role === 'admin')
        <a href="{{ route('admin.arsip.create') }}" class="btn btn-tambah px-4 py-2">
            <i class="bi bi-plus-lg me-1"></i> Tambah Arsip
        </a>
        @else
        <a href="{{ route('pengguna.arsip.create') }}" class="btn btn-tambah px-4 py-2">
            <i class="bi bi-plus-lg me-1"></i> Tambah Arsip
        </a>
        @endif
    </div>

    <!-- TAB YANG SUDAH BERFUNGSI -->
    <ul class="nav nav-tabs custom-tabs mb-3">
        <li class="nav-item">
            <a class="nav-link {{ request('jenis', 'dokumen') == 'dokumen' ? 'active' : '' }}" href="{{ route(Auth::user()->role === 'admin' ? 'admin.arsip' : 'pengguna.arsip', ['jenis' => 'dokumen']) }}">
                <i class="bi bi-file-earmark-text me-2"></i> Dokumen
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('jenis') == 'foto' ? 'active' : '' }}" href="{{ route(Auth::user()->role === 'admin' ? 'admin.arsip' : 'pengguna.arsip', ['jenis' => 'foto']) }}">
                <i class="bi bi-image me-2"></i> Foto
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('jenis') == 'video' ? 'active' : '' }}" href="{{ route(Auth::user()->role === 'admin' ? 'admin.arsip' : 'pengguna.arsip', ['jenis' => 'video']) }}">
                <i class="bi bi-camera-video me-2"></i> Video
            </a>
        </li>
    </ul>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            
            <!-- FORM PENCARIAN -->
            <form action="{{ Auth::user()->role === 'admin' ? route('admin.pencarian') : route('pengguna.pencarian') }}" method="GET" class="mb-4">
                <input type="hidden" name="jenis" value="{{ request('jenis', 'dokumen') }}">
                <div class="row g-2">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" name="keyword" class="form-control border-start-0" placeholder="Cari dokumen..." value="{{ request('keyword') }}">
                            <button class="btn btn-success" style="background-color: #0f766e;" type="submit">Cari</button>
                        </div>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th width="5%" class="text-center rounded-start">No.</th>
                            <th width="25%">Nama Arsip</th>
                            <th width="15%">Jenis</th>
                            <th width="15%">Klasifikasi</th>
                            <th width="15%">Lokasi</th>
                            <th width="15%">Tanggal Upload</th>
                            <th width="10%" class="text-center rounded-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($arsips as $index => $arsip)
                            @php
                                $file = $arsip->files->first();
                                $jenis = 'Dokumen';
                                $icon = 'bi-file-earmark-pdf text-danger';
                                $badgeClass = 'badge-dokumen';
                                
                                if($file) {
                                    $ext = strtolower(pathinfo($file->nama_file, PATHINFO_EXTENSION));
                                    if(in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                        $jenis = 'Foto'; $icon = 'bi-file-earmark-image text-success'; $badgeClass = 'badge-foto';
                                    } elseif(in_array($ext, ['mp4', 'avi', 'mkv'])) {
                                        $jenis = 'Video'; $icon = 'bi-file-earmark-play text-purple'; $badgeClass = 'badge-video';
                                    }
                                }
                            @endphp
                            <tr>
                                <td class="text-center fw-semibold">{{ $arsips->firstItem() + $index }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="bi {{ $icon }} fs-4 me-3"></i>
                                        <span class="fw-semibold text-dark">{{ $arsip->judul_arsip }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge {{ $badgeClass }} px-3 py-2 rounded-pill">
                                        <i class="bi bi-check-circle-fill me-1"></i> {{ $jenis }}
                                    </span>
                                </td>
                                <td>{{ $arsip->klasifikasi->nama ?? $arsip->klasifikasi->name ?? '-' }}</td>
                                <td>{{ $arsip->lokasi->nama ?? $arsip->lokasi->name ?? '-' }}</td>
                                <td>{{ $arsip->created_at->format('d/m/Y') }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('arsip.show', $arsip->id) }}" class="btn btn-aksi btn-lihat" title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($file)
                                        <a href="{{ asset('arsip/' . $file->nama_file) }}" download class="btn btn-aksi btn-unduh" title="Unduh File">
                                            <i class="bi bi-download"></i>
                                        </a>
                                        @endif
                                        @if(Auth::user()->role === 'admin')
                                        <a href="{{ route('admin.arsip.edit', $arsip->id) }}" class="btn btn-aksi btn-edit" title="Edit Arsip">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('admin.arsip.destroy', $arsip->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus arsip ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-aksi btn-hapus" title="Hapus Arsip">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <i class="bi bi-folder-x fs-1 d-block mb-3 text-secondary opacity-50"></i>
                                    Belum ada data arsip dengan jenis ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($arsips->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-4 border-top pt-3">
                <div class="text-muted small">
                    Menampilkan {{ $arsips->firstItem() }} - {{ $arsips->lastItem() }} dari total {{ $arsips->total() }} data terbaru
                </div>
                <div>
                    {{ $arsips->links('pagination::bootstrap-5') }}
                </div>
            </div>
            @else
            <div class="d-flex justify-content-between align-items-center mt-4 border-top pt-3">
                <div class="text-muted small">
                    Menampilkan {{ $arsips->count() }} dari total {{ $arsips->total() }} data terbaru
                </div>
            </div>
            @endif

        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6 mb-3">
            <div class="card border-0 shadow-sm rounded-4 info-box h-100">
                <div class="card-body d-flex align-items-center p-4">
                    <i class="bi bi-folder2-open text-success me-3" style="font-size: 3rem;"></i>
                    <div>
                        <h6 class="fw-bold mb-2 text-dark">Informasi Singkat</h6>
                        <div class="text-muted small lh-lg">
                            Total Arsip : {{ $arsips->total() }} <br>
                            Klasifikasi : {{ \App\Models\Klasifikasi::count() ?? 0 }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card border-0 shadow-sm rounded-4 info-box h-100">
                <div class="card-body d-flex align-items-center p-4">
                    <i class="bi bi-check-circle-fill text-success me-3" style="font-size: 3rem;"></i>
                    <div>
                        <h6 class="fw-bold mb-1 text-dark">Semua fitur berjalan dengan baik!</h6>
                        <p class="text-muted small mb-0">Kelola arsip dengan lebih lengkap melalui menu Data Arsip.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
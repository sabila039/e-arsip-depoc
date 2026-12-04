@extends('layouts.app')

@section('content')
<h4 class="fw-bold text-dark mb-4">Verifikasi Arsip (SIKD → Aplikasi Ini)</h4>

@if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
@if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<div class="row g-3 mb-4">
    @foreach([['menunggu','warning','Menunggu'],['terverifikasi','success','Terverifikasi'],['ditolak','danger','Ditolak']] as [$k,$c,$l])
    <div class="col-md-3">
        <a href="{{ route('admin.verifikasi', ['status' => $k]) }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-4 border-{{ $c }}">
                <small class="text-muted">{{ $l }}</small><h3 class="fw-bold m-0">{{ $ringkasan[$k] }}</h3>
            </div>
        </a>
    </div>
    @endforeach
    <div class="col-md-3">
        <a href="{{ route('admin.verifikasi', ['sikd' => 'belum']) }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-4 border-secondary">
                <small class="text-muted">Belum di SIKD</small><h3 class="fw-bold m-0">{{ $ringkasan['belum_sikd'] }}</h3>
            </div>
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Arsip</th>
                        <th>Tahap 1: SIKD</th>
                        <th>Tahap 2: Aplikasi Ini</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($arsips as $a)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $a->judul_arsip }}</div>
                            <small class="text-muted">{{ $a->nomor_arsip }}</small>
                        </td>
                        <td>
                            @if($a->status_sikd === 'sudah')
                                <span class="badge bg-primary">Sudah</span><br>
                                <small>No: {{ $a->nomor_sikd }}<br>{{ optional($a->tgl_sikd)->format('d/m/Y') }}</small>
                                @if($a->link_sikd)<br><a href="{{ $a->link_sikd }}" target="_blank" class="small">Buka di SIKD</a>@endif
                            @else
                                <span class="badge bg-secondary">Belum</span>
                            @endif
                        </td>
                        <td>
                            <small>
                                <i class="bi bi-file-earmark-text"></i> {{ $a->files->where('jenis','dokumen')->count() }}
                                <i class="bi bi-image ms-2"></i> {{ $a->files->where('jenis','foto')->count() }}
                                <i class="bi bi-camera-video ms-2"></i> {{ $a->files->where('jenis','video')->count() }}
                            </small>
                            <br><a href="{{ route('arsip.show', $a->id) }}" class="small">Lihat file</a>
                        </td>
                        <td>
                            @include('admin.arsip._status', ['arsip' => $a])
                            @if($a->diverifikasi_at)
                                <br><small class="text-muted">oleh {{ $a->verifikator->name ?? '-' }}, {{ $a->diverifikasi_at->format('d/m/Y H:i') }}</small>
                            @endif
                            @if($a->catatan_verifikasi)<br><small class="text-muted">"{{ $a->catatan_verifikasi }}"</small>@endif
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-primary mb-1" data-bs-toggle="modal" data-bs-target="#sikd{{ $a->id }}">Data SIKD</button>
                            <button class="btn btn-sm btn-emerald mb-1" data-bs-toggle="modal" data-bs-target="#verif{{ $a->id }}">Verifikasi</button>
                        </td>
                    </tr>

                    <div class="modal fade" id="sikd{{ $a->id }}" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
                        <form method="POST" action="{{ route('admin.verifikasi.sikd', $a->id) }}">
                            @csrf @method('PUT')
                            <div class="modal-header"><h6 class="modal-title">Data SIKD — {{ $a->nomor_arsip }}</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                            <div class="modal-body">
                                <label class="form-label small">Nomor / ID di SIKD</label>
                                <input type="text" name="nomor_sikd" class="form-control mb-2" value="{{ $a->nomor_sikd }}" required>
                                <label class="form-label small">Link di SIKD (opsional)</label>
                                <input type="text" name="link_sikd" class="form-control mb-2" value="{{ $a->link_sikd }}">
                                <label class="form-label small">Tanggal Upload di SIKD</label>
                                <input type="date" name="tgl_sikd" class="form-control" value="{{ optional($a->tgl_sikd)->format('Y-m-d') }}" required>
                            </div>
                            <div class="modal-footer"><button class="btn btn-emerald">Simpan</button></div>
                        </form>
                    </div></div></div>

                    <div class="modal fade" id="verif{{ $a->id }}" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
                        <form method="POST" action="{{ route('admin.verifikasi.proses', $a->id) }}">
                            @csrf @method('PUT')
                            <div class="modal-header"><h6 class="modal-title">Verifikasi — {{ $a->nomor_arsip }}</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                            <div class="modal-body">
                                <ul class="small">
                                    <li>Tahap 1 (SIKD): <strong>{{ $a->status_sikd === 'sudah' ? 'Sudah' : 'Belum' }}</strong></li>
                                    <li>Tahap 2 (file di aplikasi ini): <strong>{{ $a->files->count() }} file</strong></li>
                                </ul>
                                <label class="form-label small">Catatan (wajib jika ditolak)</label>
                                <textarea name="catatan" class="form-control" rows="2"></textarea>
                            </div>
                            <div class="modal-footer">
                                <button name="aksi" value="ditolak" class="btn btn-outline-danger">Tolak</button>
                                <button name="aksi" value="terverifikasi" class="btn btn-emerald">Verifikasi</button>
                            </div>
                        </form>
                    </div></div></div>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-5">Tidak ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3">{{ $arsips->links() }}</div>
@endsection
@extends('layouts.app')

@section('title', 'Pencarian Arsip')

@push('styles')
<style>
    .table-rapi { border-collapse: separate; border-spacing: 0; width: 100%; border: 1px solid #e5e7eb; border-radius: 10px; overflow: hidden; }
    .table-rapi thead { background-color: #064e3b; color: #ffffff; }
    .table-rapi th { padding: 12px 15px; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; border: none; }
    .table-rapi td { padding: 12px 15px; font-size: 0.9rem; vertical-align: middle; border-bottom: 1px solid #e5e7eb; color: #374151; }
    .table-rapi tbody tr:hover { background-color: #f3f4f6; }
    .table-rapi tbody tr:last-child td { border-bottom: none; }
    .search-box { position: relative; }
    .search-box input { padding-left: 45px; border-radius: 30px; border: 2px solid #d1d5db; }
    .search-box input:focus { border-color: #059669; box-shadow: 0 0 0 0.25rem rgba(5, 150, 105, 0.25); }
    .search-box i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 1.2rem; }
</style>
@endpush

@section('content')
    <div class="row justify-content-center mb-5">
        <div class="col-md-8 text-center">
            <h3 class="fw-bold text-success mb-3"><i class="bi bi-search me-2"></i>Pencarian Arsip</h3>
            <p class="text-muted mb-4">Ketik nama arsip, kode arsip, atau tahun untuk mencari data.</p>
            
            <form action="{{ route('admin.pencarian') }}" method="GET" class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" name="q" class="form-control form-control-lg shadow-sm" placeholder="Contoh: Pemilu, ARS001, 1987..." value="{{ $keyword ?? '' }}">
            </form>
        </div>
    </div>

    @if(isset($keyword) && $keyword != '')
        <div class="card stat-card p-4">
            <h6 class="fw-bold mb-3">Hasil Pencarian untuk: <span class="text-success">"{{ $keyword }}"</span></h6>
            
            <div class="table-responsive">
                <table class="table-rapi">
                    <thead>
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="15%">Kode</th>
                            <th width="50%">Nama Arsip</th>
                            <th width="10%" class="text-center">Tahun</th>
                            <th width="20%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($arsips as $index => $arsip)
                            <tr>
                                <td class="text-center fw-bold">{{ $arsips->firstItem() + $index }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $arsip->kode_arsip }}</span></td>
                                <td>{{ $arsip->nama_arsip }}</td>
                                <td class="text-center">{{ $arsip->tahun }}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-success rounded-circle"><i class="bi bi-eye"></i></button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <i class="bi bi-folder-x fs-1 text-muted d-block mb-2"></i>
                                    <span class="text-muted">Arsip dengan kata kunci "{{ $keyword }}" tidak ditemukan.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginasi -->
            <div class="d-flex justify-content-end mt-4">
                {{ $arsips->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
@endsection
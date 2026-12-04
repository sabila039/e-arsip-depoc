@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark m-0">Detail Arsip</h4>
        <div>
            <button onclick="window.print()" class="btn btn-emerald me-2"><i class="bi bi-printer me-2"></i> Cetak Label</button>
            <a href="{{ route('admin.arsip') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-2"></i> Kembali</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4" id="print-area">
        <div class="card-body p-4">
            <div class="row">
                <!-- Kolom Kiri: QR Code, Barcode & File -->
                <div class="col-md-4 text-center mb-4 border-end">
                    
                    <!-- AREA QR CODE -->
                    <h6 class="fw-bold text-muted mb-2">QR Code Arsip</h6>
                    <div class="bg-white p-3 rounded shadow-sm d-inline-block mb-3 border">
                        <div id="qrcode"></div>
                    </div>
                    
                    <!-- AREA BARCODE -->
                    <h6 class="fw-bold text-muted mb-2 mt-3">Barcode Arsip</h6>
                    <div class="bg-white p-3 rounded shadow-sm d-inline-block border w-100 overflow-hidden">
                        <svg id="barcode"></svg>
                    </div>

                    <div class="mt-4 d-flex gap-2 justify-content-center">
                        <button onclick="downloadQR()" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-download me-1"></i> QR
                        </button>
                        <button onclick="downloadBarcode()" class="btn btn-outline-success btn-sm">
                            <i class="bi bi-download me-1"></i> Barcode
                        </button>
                    </div>

                    <hr class="my-4">

                    <!-- FILE ARSIP: dokumen, foto, video -->
                    <h6 class="fw-bold mb-3">File Arsip</h6>
                    <div class="text-start">
                        @include('admin.arsip._media', ['arsip' => $arsip])
                    </div>
                </div>

                <!-- Kolom Kanan: Informasi Detail -->
                <div class="col-md-8 ps-md-4">
                    <h3 class="fw-bold text-emerald mb-1">{{ $arsip->judul_arsip }}</h3>
                    <span class="badge bg-secondary rounded-pill mb-4">{{ $arsip->nomor_arsip }}</span>

                    <table class="table table-borderless">
                        <tr>
                            <th width="200" class="text-muted">Klasifikasi</th>
                            <td>: <span class="badge bg-primary bg-opacity-10 text-primary">{{ $arsip->klasifikasi->name ?? $arsip->klasifikasi->nama ?? '-' }}</span></td>
                        </tr>
                        <tr>
                            <th class="text-muted">Lokasi Penyimpanan</th>
                            <td>: <span class="badge bg-success bg-opacity-10 text-success">{{ $arsip->lokasi->name ?? $arsip->lokasi->nama ?? '-' }}</span></td>
                        </tr>
                        <tr>
                            <th class="text-muted">Tingkat Perkembangan</th>
                            <td>: 
                                <span class="badge bg-{{ ($arsip->tingkat_perkembangan ?? 'Asli') == 'Asli' ? 'success' : 'info' }} bg-opacity-10 text-{{ ($arsip->tingkat_perkembangan ?? 'Asli') == 'Asli' ? 'success' : 'info' }} border border-{{ ($arsip->tingkat_perkembangan ?? 'Asli') == 'Asli' ? 'success' : 'info' }}">
                                    {{ $arsip->tingkat_perkembangan ?? 'Asli' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th class="text-muted">Status</th>
                            <td>: @include('admin.arsip._status', ['arsip' => $arsip])</td>
                        </tr>
                        @if(($arsip->status_sikd ?? 'belum') === 'sudah')
                        <tr>
                            <th class="text-muted">Data SIKD</th>
                            <td>: No. {{ $arsip->nomor_sikd }} ({{ optional($arsip->tgl_sikd)->format('d/m/Y') }})
                                @if($arsip->link_sikd) - <a href="{{ $arsip->link_sikd }}" target="_blank">Buka</a>@endif
                            </td>
                        </tr>
                        @endif
                        @if($arsip->diverifikasi_at)
                        <tr>
                            <th class="text-muted">Diverifikasi</th>
                            <td>: {{ $arsip->verifikator->name ?? '-' }}, {{ $arsip->diverifikasi_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        @endif
                        @if($arsip->catatan_verifikasi)
                        <tr>
                            <th class="text-muted">Catatan</th>
                            <td>: {{ $arsip->catatan_verifikasi }}</td>
                        </tr>
                        @endif
                        <tr>
                            <th class="text-muted">Tanggal Input</th>
                            <td>: {{ \Carbon\Carbon::parse($arsip->created_at)->locale('id')->translatedFormat('d F Y, H:i') }} WIB</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Terakhir Diperbarui</th>
                            <td>: {{ \Carbon\Carbon::parse($arsip->updated_at)->locale('id')->diffForHumans() }}</td>
                        </tr>
                    </table>

                    <div class="alert alert-info mt-4 border-0 bg-info bg-opacity-10">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        Label QR Code dan Barcode di atas dapat dicetak dan ditempelkan pada fisik dokumen atau box penyimpanan. <strong>Scan QR Code dengan HP untuk langsung membuka halaman ini.</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Library QR Code & Barcode Generator -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<script>
    // AMBIL URL HALAMAN INI UNTUK DI-SCAN
    const arsipUrl = "{{ route('arsip.show', $arsip->id) }}";

    // 1. GENERATE QR CODE (Isinya URL)
    const qrcode = new QRCode(document.getElementById("qrcode"), {
        text: arsipUrl, // <-- URL Halaman Detail
        width: 150,
        height: 150,
        colorDark : "#0f766e",
        colorLight : "#ffffff",
        correctLevel : QRCode.CorrectLevel.H
    });

    // 2. GENERATE BARCODE (Kode 128)
    JsBarcode("#barcode", arsipUrl, { // <-- URL Halaman Detail
        format: "CODE128",
        lineColor: "#0f766e",
        width: 1.5, // Dikecilkan sedikit karena teks URL lebih panjang
        height: 50,
        displayValue: true,
        fontOptions: "bold",
        fontSize: 12
    });

    // 3. FUNGSI DOWNLOAD
    function downloadQR() {
        const canvas = document.querySelector('#qrcode canvas');
        const url = canvas.toDataURL("image/png");
        const a = document.createElement('a');
        a.href = url;
        a.download = 'QR-{{ $arsip->nomor_arsip }}.png';
        a.click();
    }

    function downloadBarcode() {
        const svg = document.getElementById("barcode");
        const svgData = new XMLSerializer().serializeToString(svg);
        const canvas = document.createElement("canvas");
        const svgSize = svg.getBoundingClientRect();
        
        canvas.width = svgSize.width;
        canvas.height = svgSize.height;
        const img = document.createElement("img");
        
        img.onload = function() {
            canvas.getContext("2d").drawImage(img, 0, 0);
            const a = document.createElement('a');
            a.href = canvas.toDataURL("image/png");
            a.download = 'Barcode-{{ $arsip->nomor_arsip }}.png';
            a.click();
        };
        
        img.setAttribute("src", "data:image/svg+xml;base64," + btoa(unescape(encodeURIComponent(svgData))));
    }
</script>

<style>
    @media print {
        body * { visibility: hidden; }
        #print-area, #print-area * { visibility: visible; }
        #print-area { position: absolute; left: 0; top: 0; width: 100%; }
        .btn { display: none !important; }
    }
</style>
@endpush
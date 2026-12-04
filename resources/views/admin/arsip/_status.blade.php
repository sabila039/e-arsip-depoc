@if($arsip->status_verifikasi == 'terverifikasi' || $arsip->diverifikasi_at)
    <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill">
        <i class="bi bi-check-circle-fill"></i> Terverifikasi
    </span>
@else
    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning rounded-pill">
        <i class="bi bi-hourglass-split"></i> Menunggu
    </span>
@endif
@if($arsip->files->count() > 0)
    <div class="row">
        @foreach($arsip->files as $file)
            @php
                $ext = strtolower(pathinfo($file->nama_file, PATHINFO_EXTENSION));
                $url_file = asset('arsip/' . $file->nama_file);
            @endphp
            <div class="col-md-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <span class="text-truncate fw-semibold" style="max-width: 70%;" title="{{ $file->nama_asli }}">
                            {{ $file->nama_asli }}
                        </span>
                        <a href="{{ $url_file }}" download class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-download"></i> Unduh
                        </a>
                    </div>
                    <div class="card-body text-center d-flex flex-column align-items-center justify-content-center" style="min-height: 200px; background-color: #f8fafc;">
                        
                        @if(in_array($ext, ['jpg', 'jpeg', 'png', 'webp']))
                            <img src="{{ $url_file }}" class="img-fluid rounded" style="max-height: 250px;" alt="Foto Arsip">
                        
                        @elseif(in_array($ext, ['mp4', 'avi', 'mkv', 'webm']))
                            <video width="100%" controls style="max-height: 250px;">
                                <source src="{{ $url_file }}" type="video/{{ $ext }}">
                                Browser Anda tidak mendukung tag video.
                            </video>
                        
                        @else
                            <i class="bi bi-file-earmark-pdf text-danger" style="font-size: 4rem;"></i>
                            <p class="mt-2 text-muted fw-bold">Dokumen</p>
                            <a href="{{ $url_file }}" target="_blank" class="btn btn-sm btn-primary">
                                Buka File
                            </a>
                        @endif

                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="alert alert-warning border-0">
        <i class="bi bi-exclamation-triangle me-2"></i> Tidak ada file yang dilampirkan.
    </div>
@endif
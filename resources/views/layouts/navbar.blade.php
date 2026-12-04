<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-4 py-2 shadow-sm">
    <div class="container-fluid">
        <div>
            <h6 class="mb-0 fw-bold text-dark">Sistem Informasi E-Arsip</h6>
            <small class="text-muted">Depo C – Dinas Kearsipan dan Perpustakaan Kabupaten Cirebon</small>
        </div>
        <div class="ms-auto d-flex align-items-center">
            
            <!-- NOTIFIKASI DINAMIS -->
            @php
                $notifs = Auth::user()->notifikasi()->where('is_read', 0)->latest()->take(5)->get();
                $unreadCount = $notifs->count();
            @endphp
            <div class="dropdown me-3">
                <a href="#" class="btn btn-light position-relative border-0" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell fs-5 text-secondary"></i>
                    @if($unreadCount > 0)
                        <span class="position-absolute top-25 start-75 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                            {{ $unreadCount }}
                        </span>
                    @endif
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" style="width: 300px;">
                    <li><h6 class="dropdown-header fw-bold text-dark border-bottom pb-2">Notifikasi Terbaru</h6></li>
                    @forelse($notifs as $n)
                    <li>
                        <form action="{{ route('notifikasi.read', $n->id) }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="dropdown-item text-wrap py-2">
                                <div class="fw-semibold small">{{ $n->judul }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">{{ $n->pesan }}</div>
                            </button>
                        </form>
                    </li>
                    @empty
                    <li><span class="dropdown-item text-muted text-center py-3">Tidak ada notifikasi baru</span></li>
                    @endforelse
                    @if($unreadCount > 0)
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('notifikasi.markAll') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="dropdown-item text-center text-emerald small fw-bold">Tandai Semua Dibaca</button>
                        </form>
                    </li>
                    @endif
                </ul>
            </div>

            <!-- PROFIL & LOGOUT -->
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none text-dark dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="bg-emerald text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                        <i class="bi bi-person"></i>
                    </div>
                    <div class="text-start d-none d-md-block">
                        <div class="fw-bold small">{{ Auth::user()->name }}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">{{ ucfirst(Auth::user()->role) }}</div>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger fw-bold py-2">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
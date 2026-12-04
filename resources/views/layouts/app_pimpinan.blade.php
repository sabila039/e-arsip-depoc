<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Arsip Pimpinan')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    @stack('styles')
</head>
<body class="bg-light">
    <div class="d-flex" id="wrapper">
        <!-- SIDEBAR PIMPINAN -->
        <div class="bg-emerald text-white sidebar-wrapper" id="sidebar-wrapper">
            <div class="sidebar-heading text-center py-4 border-bottom border-success border-opacity-25">
                <h5 class="fw-bold mb-0">E-Arsip</h5>
                <small class="text-warning">Depo C</small>
            </div>
            <div class="list-group list-group-flush mt-3">
                <a href="{{ route('pimpinan.dashboard') }}" class="list-group-item list-group-item-action bg-transparent text-white border-0 sidebar-link active">
                    <i class="bi bi-house-door me-2"></i> Dashboard
                </a>
                <a href="#" class="list-group-item list-group-item-action bg-transparent text-white border-0 sidebar-link">
                    <i class="bi bi-file-earmark-text me-2"></i> Data Arsip
                </a>
                <a href="#" class="list-group-item list-group-item-action bg-transparent text-white border-0 sidebar-link">
                    <i class="bi bi-search me-2"></i> Pencarian Arsip
                </a>
                <a href="#" class="list-group-item list-group-item-action bg-transparent text-white border-0 sidebar-link">
                    <i class="bi bi-bar-chart me-2"></i> Laporan
                </a>
                <a href="#" class="list-group-item list-group-item-action bg-transparent text-white border-0 sidebar-link">
                    <i class="bi bi-graph-up me-2"></i> Statistik
                </a>
                <a href="#" class="list-group-item list-group-item-action bg-transparent text-white border-0 sidebar-link">
                    <i class="bi bi-person me-2"></i> Profil
                </a>
                <hr class="text-white opacity-25 mx-3">
                <a href="#" class="list-group-item list-group-item-action bg-transparent text-white border-0 sidebar-link">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </a>
            </div>
        </div>

        <!-- KONTEN UTAMA -->
        <div id="page-content-wrapper" class="w-100 d-flex flex-column" style="min-height: 100vh;">
            <!-- NAVBAR PIMPINAN -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-4 py-2 shadow-sm">
                <div class="container-fluid">
                    <div>
                        <h6 class="mb-0 fw-bold text-dark">Sistem Informasi E-Arsip</h6>
                        <small class="text-muted">Depo C – Dinas Kearsipan dan Perpustakaan Kabupaten Cirebon</small>
                    </div>
                    <div class="ms-auto d-flex align-items-center">
                        <a href="#" class="btn btn-light position-relative me-3 border-0">
                            <i class="bi bi-bell fs-5 text-secondary"></i>
                            <span class="position-absolute top-25 start-75 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                        </a>
                        <div class="d-flex align-items-center">
                            <div class="bg-emerald text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                                <i class="bi bi-person"></i>
                            </div>
                            <div class="text-start d-none d-md-block">
                                <div class="fw-bold small">Bapak/Ibu Pimpinan</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Pimpinan</div>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- ISI KONTEN -->
            <div class="container-fluid px-4 py-3 flex-grow-1">
                @yield('content')
            </div>

            <!-- FOOTER -->
            <footer class="bg-white border-top py-3 px-4 mt-auto">
                <div class="d-flex justify-content-between align-items-center small text-muted">
                    <div>&copy; {{ date('Y') }} Sistem Informasi E-Arsip | Dinas Kearsipan dan Perpustakaan Kabupaten Cirebon</div>
                    <div><i class="bi bi-shield-check text-success me-1"></i> Data Aman & Terpercaya</div>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
@php
    $role = Auth::user()->role;

    if ($role === 'pimpinan') {
        $menus = [
            ['pimpinan.dashboard',  'bi-house-door-fill',        'Dashboard'],
            ['pimpinan.arsip',      'bi-file-earmark-text-fill', 'Data Arsip'],
            ['pimpinan.laporan',    'bi-file-earmark-bar-graph', 'Laporan'],
            ['pimpinan.statistik',  'bi-bar-chart-fill',         'Statistik'],
        ];
    } elseif ($role === 'pengguna') { 
        $menus = [
            ['pengguna.dashboard',   'bi-house-door-fill',        'Dashboard'],
            ['pengguna.arsip',       'bi-file-earmark-text-fill', 'Data Arsip'],
            ['pengguna.arsip.create','bi-file-earmark-pdf-fill',  'Unggah Arsip'],
        ];
    } else {
        $menus = [
            ['admin.dashboard',     'bi-house-door-fill',        'Dashboard'],
            ['admin.arsip',         'bi-file-earmark-text-fill', 'Data Arsip'],
            // NAMA MENU SUDAH DIGANTI JADI LEBIH SINGKAT
            ['admin.klasifikasi',   'bi-tags-fill',              'Klasifikasi & Lokasi'], 
            ['admin.arsip.create',  'bi-file-earmark-pdf-fill',  'Digitalisasi Arsip'],
            ['admin.laporan',       'bi-bar-chart-fill',         'Laporan'],
            ['admin.import_export', 'bi-file-earmark-excel-fill','Import / Export'],
            ['admin.users',         'bi-people-fill',            'Manajemen Pengguna'],
        ];
    }
@endphp

<style>
    /* 
       Memaksa sidebar untuk selalu memenuhi tinggi layar (100vh) 
       dan menempel dari atas sampai bawah agar tidak ada ruang kosong.
    */
    #sidebar-wrapper {
        position: fixed !important;
        top: 0 !important;
        bottom: 0 !important;
        left: 0 !important;
        width: 260px !important; 
        background-color: #064e3b !important; /* Hijau Emerald Gelap */
        overflow-y: auto !important; /* Bisa discroll jika menu terlalu banyak */
        z-index: 1000 !important;
        display: flex;
        flex-direction: column;
    }

    /* Membuat scrollbar tipis dan rapi (tidak mengganggu tampilan) */
    #sidebar-wrapper::-webkit-scrollbar { width: 5px; }
    #sidebar-wrapper::-webkit-scrollbar-track { background: transparent; }
    #sidebar-wrapper::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 5px; }

    .sidebar-brand {
        padding: 20px 15px;
        text-align: center;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    
    .sidebar-brand img {
        height: 60px;
        width: 60px;
        object-fit: contain;
        background: white;
        border-radius: 50%;
        padding: 5px;
        margin-bottom: 10px;
    }

    .sidebar-menu {
        margin-top: 15px;
        flex-grow: 0; /* Mencegah menu mendorong tombol logout ke bawah layar */
    }

    .sidebar-link {
        color: rgba(255, 255, 255, 0.8) !important;
        padding: 12px 20px;
        margin: 4px 15px;
        border-radius: 8px;
        text-decoration: none;
        display: block;
        transition: 0.2s;
    }

    .sidebar-link:hover, .sidebar-link.active {
        background-color: #0f766e !important; /* Warna Hijau saat aktif */
        color: #ffffff !important;
        font-weight: 600;
    }

    .sidebar-logout {
        margin-top: 10px; /* Jarak pas dari menu terakhir */
        padding: 15px;
        padding-bottom: 30px; /* Sedikit ruang di paling bawah */
    }

    .btn-logout {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        border-radius: 8px;
        padding: 10px;
        width: 100%;
        text-align: left;
        font-weight: 500;
        transition: 0.2s;
    }

    .btn-logout:hover {
        background: rgba(255, 255, 255, 0.1);
    }
</style>

<div class="sidebar-wrapper text-white" id="sidebar-wrapper">
    <!-- Logo & Brand -->
    <div class="sidebar-brand">
        <img src="{{ asset('images/logo.jpg') }}" alt="Logo Instansi">
        <h5 class="fw-bold m-0 text-white">E-Arsip</h5>
        <small class="text-warning">Depo C</small>
    </div>
    
    <!-- Menu Navigasi -->
    <nav class="sidebar-menu">
        @foreach($menus as [$route, $icon, $label])
            <a href="{{ route($route) }}" class="sidebar-link {{ request()->routeIs($route) ? 'active' : '' }}">
                <i class="bi {{ $icon }} me-2"></i> {{ $label }}
            </a>
        @endforeach
    </nav>
    
    <!-- Tombol Logout -->
    <div class="sidebar-logout">
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-box-arrow-in-right me-2"></i> Logout
            </button>
        </form>
    </div>
</div>
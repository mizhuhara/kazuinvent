<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - KazuInvent</title>
    <meta name="description" content="Sistem Informasi Inventaris KazuInvent - Kelola inventaris dengan mudah dan efisien">

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --primary-light: #e0e7ff;
            --secondary: #64748b;
            --success: #059669;
            --warning: #d97706;
            --danger: #dc2626;
            --info: #0284c7;
            --sidebar-width: 260px;
            --sidebar-bg: #0f172a;
            --sidebar-text: #cbd5e1;
            --sidebar-hover: rgba(79,70,229,0.15);
            --sidebar-active: #4f46e5;
            --topbar-height: 64px;
            --card-shadow: 0 1px 3px rgba(0,0,0,.08), 0 4px 16px rgba(0,0,0,.06);
            --border-radius: 12px;
            --transition: 0.2s ease;
        }

        [data-bs-theme="dark"] {
            --sidebar-bg: #020617;
            --sidebar-text: #94a3b8;
            --card-shadow: 0 1px 3px rgba(0,0,0,.3), 0 4px 16px rgba(0,0,0,.2);
        }

        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
            overflow-x: hidden;
        }
        [data-bs-theme="dark"] body { background: #0f172a; }

        /* ===== SIDEBAR ===== */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0; left: 0;
            z-index: 1040;
            transition: transform var(--transition), width var(--transition);
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 24px rgba(0,0,0,.15);
        }

        #sidebar.collapsed {
            width: 70px;
        }

        .sidebar-brand {
            height: var(--topbar-height);
            display: flex;
            align-items: center;
            padding: 0 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,.07);
            gap: 0.75rem;
            overflow: hidden;
        }

        .sidebar-brand .brand-icon {
            width: 36px; height: 36px;
            background: var(--primary);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 1.1rem;
            flex-shrink: 0;
        }

        .sidebar-brand .brand-text {
            font-size: 1.1rem;
            font-weight: 700;
            color: #fff;
            white-space: nowrap;
            transition: opacity var(--transition);
        }

        #sidebar.collapsed .brand-text,
        #sidebar.collapsed .nav-label,
        #sidebar.collapsed .nav-text,
        #sidebar.collapsed .nav-badge { opacity: 0; width: 0; overflow: hidden; }

        .sidebar-nav { flex: 1; padding: 1rem 0; overflow-y: auto; overflow-x: hidden; }
        .sidebar-nav::-webkit-scrollbar { width: 4px; }
        .sidebar-nav::-webkit-scrollbar-track { background: transparent; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,.1); border-radius: 2px; }

        .nav-section-label {
            padding: 0.5rem 1.25rem;
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: rgba(255,255,255,.3);
            text-transform: uppercase;
            white-space: nowrap;
        }

        .nav-item-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 1.25rem;
            color: var(--sidebar-text);
            text-decoration: none;
            transition: all var(--transition);
            border-radius: 0;
            position: relative;
            overflow: hidden;
            white-space: nowrap;
            margin: 1px 0.5rem;
            border-radius: 8px;
        }

        .nav-item-link:hover {
            background: var(--sidebar-hover);
            color: #fff;
        }

        .nav-item-link.active {
            background: var(--primary);
            color: #fff;
            box-shadow: 0 4px 12px rgba(79,70,229,.4);
        }

        .nav-item-link .nav-icon {
            font-size: 1.1rem;
            width: 22px;
            text-align: center;
            flex-shrink: 0;
        }

        .nav-item-link .nav-text {
            font-size: 0.875rem;
            font-weight: 500;
            flex: 1;
        }

        .sidebar-footer {
            padding: 1rem;
            border-top: 1px solid rgba(255,255,255,.07);
        }

        /* ===== TOPBAR ===== */
        #topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--topbar-height);
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            z-index: 1030;
            transition: left var(--transition);
            box-shadow: 0 1px 8px rgba(0,0,0,.05);
        }

        [data-bs-theme="dark"] #topbar {
            background: #1e293b;
            border-bottom-color: #334155;
        }

        #topbar.sidebar-collapsed { left: 70px; }

        .topbar-toggle {
            background: none; border: none;
            font-size: 1.2rem;
            color: var(--secondary);
            cursor: pointer;
            padding: 0.4rem;
            border-radius: 8px;
            transition: background var(--transition);
        }
        .topbar-toggle:hover { background: #f1f5f9; }

        /* ===== MAIN CONTENT ===== */
        #main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--topbar-height);
            padding: 1.5rem;
            transition: margin-left var(--transition);
            min-height: calc(100vh - var(--topbar-height));
        }

        #main-content.sidebar-collapsed { margin-left: 70px; }

        /* ===== CARDS ===== */
        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(0,0,0,.06);
            padding: 1rem 1.25rem;
            font-weight: 600;
        }

        [data-bs-theme="dark"] .card-header { border-bottom-color: rgba(255,255,255,.06); }

        /* ===== STAT CARDS ===== */
        .stat-card {
            border-radius: var(--border-radius);
            padding: 1.25rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            border: none;
            box-shadow: var(--card-shadow);
            transition: transform var(--transition), box-shadow var(--transition);
            overflow: hidden;
            position: relative;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 32px rgba(0,0,0,.12);
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: -30px; right: -30px;
            width: 90px; height: 90px;
            border-radius: 50%;
            background: rgba(255,255,255,.15);
        }

        .stat-icon {
            width: 54px; height: 54px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }

        .stat-value {
            font-size: 1.75rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 0.25rem;
        }

        .stat-label {
            font-size: 0.8rem;
            opacity: 0.85;
            font-weight: 500;
        }

        /* ===== BUTTONS ===== */
        .btn {
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.875rem;
            transition: all var(--transition);
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79,70,229,.35);
        }

        /* ===== BADGES ===== */
        .badge { border-radius: 6px; font-weight: 600; }

        /* ===== TABLE ===== */
        .table { font-size: 0.875rem; }
        .table th { font-weight: 600; color: var(--secondary); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; border-top: none; }
        .table-hover tbody tr { transition: background var(--transition); }

        /* ===== FORM CONTROLS ===== */
        .form-control, .form-select {
            border-radius: 8px;
            font-size: 0.875rem;
            border-color: #e2e8f0;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79,70,229,.15);
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            margin-bottom: 1.5rem;
        }
        .page-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin: 0;
        }
        .page-subtitle {
            font-size: 0.875rem;
            color: var(--secondary);
            margin-top: 0.2rem;
        }

        /* ===== TOAST ===== */
        .toast-container { z-index: 9999; }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* ===== BREADCRUMB ===== */
        .breadcrumb { margin-bottom: 0; font-size: 0.8rem; }
        .breadcrumb-item + .breadcrumb-item::before { color: #94a3b8; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            #sidebar {
                transform: translateX(-100%);
            }
            #sidebar.mobile-open {
                transform: translateX(0);
            }
            #topbar, #main-content {
                left: 0; margin-left: 0;
            }
            #main-content { padding: 1rem; }
        }

        /* ===== ANIMATIONS ===== */
        .fade-in {
            animation: fadeIn 0.3s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .pulse-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            display: inline-block;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        /* ===== SIDEBAR OVERLAY ===== */
        #sidebar-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,.5);
            z-index: 1039;
        }

        #sidebar-overlay.show { display: block; }

        /* Dropdown menu */
        .dropdown-menu { border-radius: 10px; border: 1px solid rgba(0,0,0,.08); box-shadow: 0 8px 32px rgba(0,0,0,.12); }
        .dropdown-item { font-size: 0.875rem; border-radius: 6px; margin: 2px 4px; }
        .dropdown-item:hover { background: var(--primary-light); color: var(--primary); }
    </style>

    @stack('styles')
</head>
<body>

<!-- Sidebar Overlay (mobile) -->
<div id="sidebar-overlay"></div>

<!-- SIDEBAR -->
<aside id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">
            <i class="bi bi-box2-heart-fill"></i>
        </div>
        <span class="brand-text">KazuInvent</span>
    </div>

    <nav class="sidebar-nav">
        <!-- Dashboard (semua role) -->
        <div class="nav-section-label">Utama</div>
        <a href="{{ route('dashboard') }}" class="nav-item-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 nav-icon"></i>
            <span class="nav-text">Dashboard</span>
        </a>

        @hasanyrole('super-admin|admin-inventaris|petugas-gudang')
        <!-- Data Master -->
        <div class="nav-section-label mt-2">Data Master</div>
        @hasanyrole('super-admin|admin-inventaris')
        <a href="{{ route('barang.index') }}" class="nav-item-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam nav-icon"></i>
            <span class="nav-text">Data Barang</span>
        </a>
        <a href="{{ route('kategori.index') }}" class="nav-item-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
            <i class="bi bi-tags nav-icon"></i>
            <span class="nav-text">Kategori</span>
        </a>
        <a href="{{ route('supplier.index') }}" class="nav-item-link {{ request()->routeIs('supplier.*') ? 'active' : '' }}">
            <i class="bi bi-truck nav-icon"></i>
            <span class="nav-text">Supplier</span>
        </a>
        <a href="{{ route('lokasi.index') }}" class="nav-item-link {{ request()->routeIs('lokasi.*') ? 'active' : '' }}">
            <i class="bi bi-geo-alt nav-icon"></i>
            <span class="nav-text">Lokasi</span>
        </a>
        @endhasanyrole

        <!-- Transaksi -->
        <div class="nav-section-label mt-2">Transaksi</div>
        @hasanyrole('super-admin|admin-inventaris|petugas-gudang')
        <a href="{{ route('barang-masuk.index') }}" class="nav-item-link {{ request()->routeIs('barang-masuk.*') ? 'active' : '' }}">
            <i class="bi bi-box-arrow-in-down nav-icon"></i>
            <span class="nav-text">Barang Masuk</span>
        </a>
        <a href="{{ route('barang-keluar.index') }}" class="nav-item-link {{ request()->routeIs('barang-keluar.*') ? 'active' : '' }}">
            <i class="bi bi-box-arrow-up nav-icon"></i>
            <span class="nav-text">Barang Keluar</span>
        </a>
        @endhasanyrole
        @endhasanyrole

        <!-- Peminjaman -->
        <div class="nav-section-label mt-2">Peminjaman</div>
        <a href="{{ route('peminjaman.index') }}" class="nav-item-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-left-right nav-icon"></i>
            <span class="nav-text">Peminjaman</span>
        </a>
        @hasanyrole('super-admin|admin-inventaris')
        <a href="{{ route('pengembalian.index') }}" class="nav-item-link {{ request()->routeIs('pengembalian.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-return-left nav-icon"></i>
            <span class="nav-text">Pengembalian</span>
        </a>
        @endhasanyrole

        <!-- Kondisi & Stok -->
        @hasanyrole('super-admin|admin-inventaris|petugas-gudang')
        <div class="nav-section-label mt-2">Kondisi & Stok</div>
        <a href="{{ route('barang-rusak.index') }}" class="nav-item-link {{ request()->routeIs('barang-rusak.*') ? 'active' : '' }}">
            <i class="bi bi-exclamation-triangle nav-icon"></i>
            <span class="nav-text">Barang Rusak</span>
        </a>
        <a href="{{ route('stock-opname.index') }}" class="nav-item-link {{ request()->routeIs('stock-opname.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-check nav-icon"></i>
            <span class="nav-text">Stock Opname</span>
        </a>
        @endhasanyrole

        <!-- Laporan & Admin -->
        @hasanyrole('super-admin|admin-inventaris|pimpinan')
        <div class="nav-section-label mt-2">Laporan & Admin</div>
        <a href="{{ route('laporan.index') }}" class="nav-item-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-bar-graph nav-icon"></i>
            <span class="nav-text">Laporan</span>
        </a>
        @endhasanyrole
        @role('super-admin')
        <a href="{{ route('user.index') }}" class="nav-item-link {{ request()->routeIs('user.*') ? 'active' : '' }}">
            <i class="bi bi-people nav-icon"></i>
            <span class="nav-text">Manajemen User</span>
        </a>
        @endrole
    </nav>

    <div class="sidebar-footer">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-item-link w-100 border-0 text-start" style="background:none">
                <i class="bi bi-box-arrow-right nav-icon text-danger"></i>
                <span class="nav-text text-danger">Keluar</span>
            </button>
        </form>
    </div>
</aside>

<!-- TOPBAR -->
<header id="topbar">
    <button class="topbar-toggle me-3" id="sidebarToggle" title="Toggle Sidebar">
        <i class="bi bi-list"></i>
    </button>

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="d-none d-md-block flex-grow-1">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
            @yield('breadcrumb')
        </ol>
    </nav>

    <div class="d-flex align-items-center gap-3 ms-auto">
        <!-- Dark mode toggle -->
        <button class="topbar-toggle" id="darkModeToggle" title="Toggle Dark Mode">
            <i class="bi bi-moon-stars" id="darkModeIcon"></i>
        </button>

        <!-- Notifications -->
        <div class="dropdown">
            <button class="topbar-toggle position-relative" data-bs-toggle="dropdown" title="Notifikasi">
                <i class="bi bi-bell"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem">3</span>
            </button>
            <div class="dropdown-menu dropdown-menu-end p-0" style="width:320px">
                <div class="p-3 border-bottom fw-semibold d-flex justify-content-between">
                    Notifikasi <span class="badge bg-danger">3</span>
                </div>
                <div class="p-2">
                    <a class="dropdown-item px-3 py-2 rounded" href="#">
                        <div class="d-flex gap-2 align-items-start">
                            <span class="pulse-dot bg-warning mt-1"></span>
                            <div>
                                <div class="fw-semibold small">Stok Rendah</div>
                                <div class="text-muted" style="font-size:.8rem">Beberapa barang mendekati stok minimum</div>
                            </div>
                        </div>
                    </a>
                    <a class="dropdown-item px-3 py-2 rounded" href="{{ route('peminjaman.index') }}">
                        <div class="d-flex gap-2 align-items-start">
                            <span class="pulse-dot bg-primary mt-1"></span>
                            <div>
                                <div class="fw-semibold small">Peminjaman Menunggu</div>
                                <div class="text-muted" style="font-size:.8rem">Ada peminjaman yang belum disetujui</div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- User dropdown -->
        <div class="dropdown">
            <button class="btn btn-light btn-sm d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                <img src="{{ auth()->user()->avatar_url }}" class="rounded-circle" width="28" height="28" style="object-fit:cover">
                <div class="text-start d-none d-lg-block">
                    <div class="fw-semibold lh-1" style="font-size:.8rem">{{ auth()->user()->name }}</div>
                    <div class="text-muted lh-1" style="font-size:.7rem">{{ auth()->user()->role_display }}</div>
                </div>
                <i class="bi bi-chevron-down small"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end mt-1">
                <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i> Profil Saya</a></li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i> Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>

<!-- MAIN CONTENT -->
<main id="main-content">
    <div class="fade-in">
        @yield('content')
    </div>
</main>

<!-- Toast Container -->
<div class="toast-container position-fixed top-0 end-0 p-3">
    @if(session('success'))
    <div class="toast align-items-center text-bg-success border-0 show" role="alert">
        <div class="d-flex">
            <div class="toast-body"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    @endif
    @if(session('error'))
    <div class="toast align-items-center text-bg-danger border-0 show" role="alert">
        <div class="d-flex">
            <div class="toast-body"><i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    @endif
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

<script>
// Sidebar toggle
const sidebar = document.getElementById('sidebar');
const topbar = document.getElementById('topbar');
const mainContent = document.getElementById('main-content');
const overlay = document.getElementById('sidebar-overlay');
const sidebarToggle = document.getElementById('sidebarToggle');

let isMobile = window.innerWidth < 768;

sidebarToggle.addEventListener('click', () => {
    if (isMobile) {
        sidebar.classList.toggle('mobile-open');
        overlay.classList.toggle('show');
    } else {
        sidebar.classList.toggle('collapsed');
        topbar.classList.toggle('sidebar-collapsed');
        mainContent.classList.toggle('sidebar-collapsed');
        localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
    }
});

overlay.addEventListener('click', () => {
    sidebar.classList.remove('mobile-open');
    overlay.classList.remove('show');
});

window.addEventListener('resize', () => {
    isMobile = window.innerWidth < 768;
});

// Restore sidebar state
if (!isMobile && localStorage.getItem('sidebarCollapsed') === 'true') {
    sidebar.classList.add('collapsed');
    topbar.classList.add('sidebar-collapsed');
    mainContent.classList.add('sidebar-collapsed');
}

// Dark mode
const darkBtn = document.getElementById('darkModeToggle');
const darkIcon = document.getElementById('darkModeIcon');
const htmlEl = document.documentElement;

function setDarkMode(dark) {
    htmlEl.setAttribute('data-bs-theme', dark ? 'dark' : 'light');
    darkIcon.className = dark ? 'bi bi-sun' : 'bi bi-moon-stars';
    localStorage.setItem('darkMode', dark);
}

darkBtn.addEventListener('click', () => {
    const isDark = htmlEl.getAttribute('data-bs-theme') === 'dark';
    setDarkMode(!isDark);
});

// Restore dark mode
setDarkMode(localStorage.getItem('darkMode') === 'true');

// Auto-hide toasts
document.querySelectorAll('.toast').forEach(el => {
    setTimeout(() => {
        const toast = bootstrap.Toast.getOrCreateInstance(el);
        toast.hide();
    }, 5000);
});

// DataTables default config
$.extend(true, $.fn.dataTable.defaults, {
    language: {
        url: 'https://cdn.datatables.net/plug-ins/2.0.8/i18n/id.json'
    },
    pageLength: 15,
    responsive: true,
});

// Confirm delete
function confirmDelete(formId) {
    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: 'Data yang dihapus tidak dapat dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(formId).submit();
        }
    });
}
</script>

@stack('scripts')
</body>
</html>

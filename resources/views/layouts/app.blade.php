<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Klosset</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #1e2a3a;
            --sidebar-hover: #2d3f54;
            --sidebar-active: #3b82f6;
            --topbar-height: 60px;
        }

        * { font-family: 'Inter', sans-serif; }

        body { background-color: #f1f5f9; overflow-x: hidden; }

        /* ===== SIDEBAR ===== */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0; left: 0;
            z-index: 1050;
            transition: transform .3s ease;
            display: flex;
            flex-direction: column;
        }

        #sidebar .sidebar-brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        #sidebar .sidebar-brand h5 {
            color: #fff;
            font-weight: 700;
            font-size: 1.1rem;
            margin: 0;
            letter-spacing: -.3px;
        }

        #sidebar .sidebar-brand span {
            font-size: .75rem;
            color: rgba(255,255,255,.45);
        }

        #sidebar .nav-section-label {
            font-size: .65rem;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: rgba(255,255,255,.3);
            padding: .75rem 1.5rem .35rem;
        }

        #sidebar .nav-link {
            color: rgba(255,255,255,.65);
            padding: .55rem 1.5rem;
            border-radius: 0;
            display: flex;
            align-items: center;
            gap: .65rem;
            font-size: .875rem;
            font-weight: 400;
            transition: all .2s;
        }

        #sidebar .nav-link i { font-size: 1rem; width: 1.1rem; flex-shrink: 0; }

        #sidebar .nav-link:hover {
            background: var(--sidebar-hover);
            color: #fff;
        }

        #sidebar .nav-link.active {
            background: var(--sidebar-active);
            color: #fff;
            font-weight: 500;
        }

        #sidebar .sidebar-footer {
            margin-top: auto;
            padding: 1rem 1.5rem;
            border-top: 1px solid rgba(255,255,255,.08);
        }

        #sidebar .sidebar-footer .user-info small {
            color: rgba(255,255,255,.4);
            font-size: .72rem;
        }

        #sidebar .sidebar-footer .user-info strong {
            color: #fff;
            font-size: .85rem;
            display: block;
            line-height: 1.2;
        }

        /* ===== TOPBAR ===== */
        #topbar {
            height: var(--topbar-height);
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            z-index: 1040;
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            gap: 1rem;
        }

        #topbar .page-title {
            font-size: 1rem;
            font-weight: 600;
            color: #1e293b;
            margin: 0;
        }

        /* ===== MAIN CONTENT ===== */
        #main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--topbar-height);
            padding: 1.5rem;
            min-height: calc(100vh - var(--topbar-height));
        }

        /* ===== CARDS ===== */
        .card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0,0,0,.06);
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: .875rem 1.25rem;
            font-weight: 600;
            font-size: .9rem;
        }

        /* ===== STAT CARDS ===== */
        .stat-card {
            border-radius: 10px;
            padding: 1.25rem;
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .stat-card .stat-icon {
            font-size: 2rem;
            opacity: .25;
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
        }

        .stat-card .stat-value { font-size: 1.75rem; font-weight: 700; line-height: 1; }
        .stat-card .stat-label { font-size: .78rem; opacity: .85; margin-top: .25rem; }

        .stat-blue   { background: linear-gradient(135deg, #3b82f6, #2563eb); }
        .stat-green  { background: linear-gradient(135deg, #10b981, #059669); }
        .stat-orange { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .stat-red    { background: linear-gradient(135deg, #ef4444, #dc2626); }
        .stat-purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
        .stat-teal   { background: linear-gradient(135deg, #14b8a6, #0d9488); }

        /* ===== BADGES ===== */
        .badge-stok-aman   { background: #d1fae5; color: #065f46; }
        .badge-stok-rendah { background: #fef3c7; color: #92400e; }
        .badge-stok-habis  { background: #fee2e2; color: #991b1b; }

        /* ===== TABLE ===== */
        .table th {
            font-size: .75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: #64748b;
            border-bottom: 2px solid #e2e8f0;
        }

        .table td { font-size: .875rem; vertical-align: middle; }

        /* ===== FORMS ===== */
        .form-label { font-size: .83rem; font-weight: 500; color: #374151; }
        .form-control, .form-select {
            font-size: .875rem;
            border-color: #d1d5db;
        }
        .form-control:focus, .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,.15);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #topbar { left: 0; }
            #main-content { margin-left: 0; }
        }

        /* ===== BREADCRUMB ===== */
        .breadcrumb { font-size: .8rem; margin-bottom: 0; }
        .breadcrumb-item.active { color: #64748b; }

        /* ===== DETAIL ITEMS ===== */
        .detail-item-row {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: .75rem 1rem;
            margin-bottom: .5rem;
        }

        .btn-remove-item { color: #ef4444; cursor: pointer; border: none; background: none; }
        .btn-remove-item:hover { color: #b91c1c; }
        
        /* ===== DARK MODE ===== */
body.dark {
    background-color: #0f172a !important;
    color: #e2e8f0 !important;
}
body.dark #sidebar {
    background: #0d1117;
    border-right: 1px solid #1e293b;
}
body.dark #topbar {
    background: #1e293b;
    border-bottom: 1px solid #334155;
}
body.dark #topbar .page-title { color: #f1f5f9; }
body.dark #main-content { background: #0f172a; }

/* Card */
body.dark .card {
    background: #1e293b;
    border-color: #334155;
}
body.dark .card-header {
    background: #1e293b;
    border-bottom-color: #334155;
    color: #f1f5f9;
}
body.dark .card-body  { background: #1e293b; }
body.dark .card-footer { background: #1e293b !important; border-top-color: #334155; }

/* Table */
body.dark .table { color: #e2e8f0; }
body.dark .table th { color: #94a3b8; border-bottom-color: #334155; }
body.dark .table td { border-color: #263348; }
body.dark .table-hover tbody tr:hover td { background: #263348; }

/* Form */
body.dark .form-control,
body.dark .form-select {
    background: #0f172a;
    border-color: #334155;
    color: #e2e8f0;
}
body.dark .form-control:focus,
body.dark .form-select:focus {
    background: #0f172a;
    border-color: #3b82f6;
    color: #e2e8f0;
}
body.dark .form-control.bg-light { background: #263348 !important; color: #94a3b8; }
body.dark .form-label { color: #cbd5e1; }
body.dark .form-text  { color: #64748b; }
body.dark .input-group-text {
    background: #263348;
    border-color: #334155;
    color: #94a3b8;
}

/* Detail row */
body.dark .detail-item-row {
    background: #263348;
    border-color: #334155;
}

/* Text */
body.dark .text-muted  { color: #64748b !important; }
body.dark .text-dark   { color: #e2e8f0 !important; }
body.dark .breadcrumb-item.active { color: #64748b; }
body.dark .breadcrumb-item a { color: #93c5fd; }

/* Badge topbar tanggal */
body.dark .badge.bg-light {
    background: #263348 !important;
    color: #94a3b8 !important;
    border-color: #334155 !important;
}

/* Alert */
body.dark .alert-success {
    background: #052e16;
    border-color: #166534;
    color: #86efac;
}
body.dark .alert-danger {
    background: #2d0a0a;
    border-color: #991b1b;
    color: #fca5a5;
}

/* Tombol toggle dark */
body.dark #darkModeToggle { color: #f59e0b; background: #263348; }
body:not(.dark) #darkModeToggle { color: #64748b; }
   
   
   
   
   </style>




    @stack('styles')
</head>
<body>

    <!-- ===== SIDEBAR ===== -->
    <nav id="sidebar">
        <div class="sidebar-brand">
            <div class="d-flex align-items-center gap-2">
                <div style="width:34px;height:34px;background:#3b82f6;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-boxes text-white" style="font-size:1.1rem;"></i>
                </div>
                <div>
                    <h5>Klosset</h5>
                    <span>Sistem Inventaris Barang</span>
                </div>
            </div>
        </div>

        <div class="pt-2 pb-2 flex-grow-1 overflow-auto">
            <div class="nav-section-label">Utama</div>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>

            <div class="nav-section-label mt-2">Master Data</div>
            <a href="{{ route('barang.index') }}" class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i> Data Barang
            </a>
            <a href="{{ route('kategori.index') }}" class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                <i class="bi bi-tag"></i> Kategori Barang
            </a>
            <a href="{{ route('supplier.index') }}" class="nav-link {{ request()->routeIs('supplier.*') ? 'active' : '' }}">
                <i class="bi bi-truck"></i> Supplier
            </a>

            <div class="nav-section-label mt-2">Transaksi</div>
            <a href="{{ route('barang-masuk.index') }}" class="nav-link {{ request()->routeIs('barang-masuk.*') ? 'active' : '' }}">
                <i class="bi bi-box-arrow-in-down"></i> Barang Masuk
            </a>
            <a href="{{ route('barang-keluar.index') }}" class="nav-link {{ request()->routeIs('barang-keluar.*') ? 'active' : '' }}">
                <i class="bi bi-box-arrow-up"></i> Barang Keluar
            </a>

            <div class="nav-section-label mt-2">Laporan</div>
            <a href="{{ route('laporan.stok') }}" class="nav-link {{ request()->routeIs('laporan.stok') ? 'active' : '' }}">
                <i class="bi bi-clipboard-data"></i> Laporan Stok
            </a>
            <a href="{{ route('laporan.masuk') }}" class="nav-link {{ request()->routeIs('laporan.masuk') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph"></i> Laporan Masuk
            </a>
            <a href="{{ route('laporan.keluar') }}" class="nav-link {{ request()->routeIs('laporan.keluar') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph"></i> Laporan Keluar
            </a>

            @if(auth()->user()->isAdmin())
            <div class="nav-section-label mt-2">Admin</div>
            <a href="{{ route('user.index') }}" class="nav-link {{ request()->routeIs('user.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Kelola Pengguna
            </a>
            <a href="{{ route('audit-trail.index') }}" class="nav-link {{ request()->routeIs('audit-trail.*') ? 'active' : '' }}">
    <i class="bi bi-clock-history"></i> Audit Trail
</a> 
            @endif
        </div>

        <div class="sidebar-footer">
            <div class="d-flex align-items-center gap-2">
                <div style="width:34px;height:34px;background:#2d3f54;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-person-fill text-white" style="font-size:.9rem;"></i>
                </div>
                <div class="user-info flex-grow-1 overflow-hidden">
                    <strong class="text-truncate d-block">{{ auth()->user()->name }}</strong>
                    <small>{{ ucfirst(auth()->user()->role) }}</small>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm p-1" style="color:rgba(255,255,255,.4);" title="Logout">
                        <i class="bi bi-box-arrow-right" style="font-size:1rem;"></i>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- ===== TOPBAR ===== -->
    <div id="topbar">
        <button class="btn btn-sm d-md-none" id="sidebarToggle">
            <i class="bi bi-list fs-5"></i>
        </button>
        <div class="flex-grow-1">
            <p class="page-title">@yield('page-title', 'Dashboard')</p>
            @hasSection('breadcrumb')
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    @yield('breadcrumb')
                </ol>
            </nav>
            @endif
        </div>
        <div class="ms-auto d-flex align-items-center gap-2">
    <span class="badge bg-light text-dark border" style="font-size:.72rem;">
        <i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('d M Y') }}
    </span>
    <button class="btn btn-sm border-0" id="darkModeToggle" title="Toggle Dark Mode"
            style="width:32px;height:32px;padding:0;border-radius:8px;">
        <i class="bi bi-moon-fill" id="darkIcon" style="font-size:.9rem;"></i>
    </button>
</div>
    </div>

    <!-- ===== MAIN CONTENT ===== -->
    <main id="main-content">
        {{-- Alert Messages --}}
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-3" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-3" role="alert">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span>{{ session('error') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-3">
            <div class="d-flex align-items-center gap-2 mb-1">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <strong>Terdapat kesalahan:</strong>
            </div>
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                <li style="font-size:.875rem;">{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')
    </main>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js -->
    <!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<!-- QR Code -->
<!-- QRCode.js -->
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>

    <script>
    // Sidebar toggle mobile
    document.getElementById('sidebarToggle')?.addEventListener('click', () => {
        document.getElementById('sidebar').classList.toggle('show');
    });

    // Auto dismiss alerts
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(el => {
            bootstrap.Alert.getOrCreateInstance(el)?.close();
        });
    }, 5000);

    // ===== DARK MODE =====
    const darkBtn  = document.getElementById('darkModeToggle');
    const darkIcon = document.getElementById('darkIcon');

    function applyDark(isDark) {
        document.body.classList.toggle('dark', isDark);
        darkIcon.className = isDark ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
        darkIcon.style.color = isDark ? '#f59e0b' : '#64748b';
    }

    // Load preference dari localStorage
    applyDark(localStorage.getItem('darkMode') === 'true');

    darkBtn.addEventListener('click', () => {
        const isDark = !document.body.classList.contains('dark');
        localStorage.setItem('darkMode', isDark);
        applyDark(isDark);
    });
</script>


    @stack('scripts')
</body>
</html>
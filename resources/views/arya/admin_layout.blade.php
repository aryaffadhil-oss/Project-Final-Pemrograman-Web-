<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin PPDB - arya fadhiil ramadhan')</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon.png') }}">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        html { scroll-behavior: smooth; }
        body { display: flex; background-color: #f1f5f9; min-height: 100vh; }
        
        /* Sidebar Orisinal */
        .sidebar { width: 260px; background: #0f172a; color: white; padding: 20px; display: flex; flex-direction: column; overflow-y: auto; }
        .sidebar::-webkit-scrollbar { width: 5px; }
        .sidebar::-webkit-scrollbar-thumb { background: #334155; border-radius: 5px; }
        
        .admin-profile { text-align: center; margin-bottom: 25px; padding-bottom: 20px; border-bottom: 1px solid #334155; }
        .admin-avatar { width: 70px; height: 70px; background: #3b82f6; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 10px auto; box-shadow: 0 4px 6px rgba(0,0,0,0.3); }
        .admin-name { font-size: 16px; margin: 0; color: #f8fafc; }
        .admin-role { color: #94a3b8; font-size: 12px; }

        .menu-category { color: #64748b; font-size: 11px; margin-top: 15px; margin-bottom: 8px; display: block; text-transform: uppercase; font-weight: bold; letter-spacing: 1px; }
        .menu-item { padding: 12px 15px; color: #cbd5e1; text-decoration: none; display: flex; align-items: center; gap: 12px; border-radius: 8px; margin-bottom: 8px; transition: 0.3s; font-size: 14px; }
        .menu-item:hover, .menu-item.active { background: #3b82f6; color: white; }
        .logout-btn { margin-top: 15px; background: #ef4444; color: white; text-align: center; justify-content: center; }
        .logout-btn:hover { background: #dc2626; }

        /* Konten Utama */
        .main-content { flex: 1; padding: 30px; overflow-y: auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header h1 { color: #1e293b; font-size: 1.8rem; }
        .header p { color: #64748b; margin-top: 5px; }
        .header-actions { display: flex; gap: 10px; }
        
        /* Grid & Kartu (Kembali ke desain lama) */
        .stats-grid, .jurusan-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border-left: 5px solid #3b82f6; display: flex; justify-content: space-between; align-items: center; }
        .stat-card h3 { font-size: 14px; color: #64748b; text-transform: uppercase; margin-bottom: 5px; font-weight: 600; }
        .stat-card h1 { font-size: 32px; color: #1e293b; font-weight: bold; }
        .stat-icon { font-size: 40px; color: #cbd5e1; }

        /* Tabel Data Orisinal */
        .table-container { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); overflow-x: auto; margin-bottom: 30px;}
        .table-container h3 { margin-bottom: 15px; color: #1e293b; display: flex; align-items: center; gap: 10px; font-size: 1.1rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        th { background-color: #f8fafc; font-weight: 600; color: #475569; }
        tr:hover { background-color: #f1f5f9; }
        
        /* Badges / Label yang lebih kecil dan rapi */
        .badge, .status-chip { padding: 5px 10px; border-radius: 50px; font-size: 12px; font-weight: bold; display: inline-block;}
        .bg-success { background: #dcfce7; color: #166534; }
        .bg-danger { background: #fee2e2; color: #991b1b; }
        .bg-warning { background: #fef9c3; color: #854d0e; }
        .bg-prestasi { background: #fef3c7; color: #92400e; }
        .bg-nilai { background: #e0e7ff; color: #4338ca; }
        
        /* Tombol Aksi yang Mungil & Proporsional */
        .btn-action { text-decoration: none; padding: 8px 12px; border-radius: 6px; font-size: 13px; font-weight: bold; display: inline-flex; align-items: center; gap: 5px; transition: 0.3s; border: none; cursor: pointer; color: white;}
        .btn-print { background: #10b981; }
        .btn-excel { background: #3b82f6; }
        .btn-delete { background: #fee2e2; color: #ef4444; }
        .btn-delete:hover { background: #ef4444; color: white; }

        /* --- CSS PAGINATION (TOMBOL SLIDE) --- */
        .pagination-container { display: flex; justify-content: flex-end; margin-top: 20px; margin-bottom: 5px; }
        .pagination { display: inline-flex; list-style: none; border: 1px solid #cbd5e1; border-radius: 8px; overflow: hidden; background-color: #ffffff; box-shadow: 0 1px 2px rgba(0,0,0,0.05); margin: 0; padding: 0; }
        .page-item { border-right: 1px solid #cbd5e1; }
        .page-item:last-child { border-right: none; }
        .page-link { display: flex; align-items: center; justify-content: center; padding: 10px 18px; color: #475569; text-decoration: none; font-size: 14px; background-color: #ffffff; transition: 0.3s; }
        .page-link:hover { background-color: #f1f5f9; }
        .page-item.active .page-link { background-color: #3b82f6; color: white; border-color: #3b82f6; font-weight: bold; }
        .page-item.disabled .page-link { color: #cbd5e1; background-color: #f8fafc; cursor: not-allowed; }

        @media print {
            .sidebar, .header-actions, .btn-action, .pagination-container { display: none !important; }
            .main-content { padding: 0; }
            .table-container { box-shadow: none; }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="admin-profile">
            <div class="admin-avatar">
                <i class="fas fa-user-tie"></i>
            </div>
            <h3 class="admin-name">Admin PPDB</h3>
            <span class="admin-role">Administrator Utama</span>
        </div>

        <span class="menu-category">Menu Utama</span>
        <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->is('admin/dashboard') ? 'active' : '' }}"><i class="fas fa-chart-line"></i> Dashboard</a>
        
        <!-- === INI BAGIAN YANG DIPERBAIKI (TIDAK LAGI MENGGUNAKAN #bagian-tabel) === -->
        <a href="{{ route('admin.pendaftar') }}" class="menu-item {{ request()->is('admin/pendaftar') ? 'active' : '' }}"><i class="fas fa-users"></i> Data Pendaftar</a>
        <!-- ========================================================================= -->
        
        <span class="menu-category">Manajemen Sekolah</span>
        <a href="{{ route('admin.sekolah') }}" class="menu-item {{ request()->is('admin/sekolah') ? 'active' : '' }}"><i class="fas fa-school"></i> Data Sekolah Asal</a>
        <a href="{{ route('admin.jurusan') }}" class="menu-item {{ request()->is('admin/jurusan') ? 'active' : '' }}"><i class="fas fa-cogs"></i> Pengaturan Jurusan</a>
        
        <span class="menu-category">Sistem & Laporan</span>
        <a href="{{ route('admin.rekap') }}" class="menu-item {{ request()->is('admin/rekap') ? 'active' : '' }}"><i class="fas fa-file-invoice"></i> Rekap Laporan</a>
        <a href="{{ route('admin.pengaturan') }}" class="menu-item {{ request()->is('admin/pengaturan') ? 'active' : '' }}"><i class="fas fa-user-cog"></i> Pengaturan Akun</a>

        <div style="background: #1e293b; margin-top: 25px; padding: 15px; border-radius: 10px; text-align: center; border: 1px solid #334155;">
            <p style="color: #94a3b8; font-size: 11px; text-transform: uppercase; font-weight: bold; margin-bottom: 8px;">Pendaftaran Gel 1</p>
            <span style="background: #10b981; color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block;">
                <i class="fas fa-door-open"></i> DIBUKA
            </span>
            <hr style="border: 0; border-top: 1px dashed #334155; margin: 15px 0;">
            <div style="text-align: left; padding-left: 10px;">
                <p style="color: #cbd5e1; font-size: 12px; margin-bottom: 8px;"><i class="fas fa-server" style="color: #3b82f6; width: 20px;"></i> Server: <span style="color: #10b981;">Online</span></p>
                <p style="color: #cbd5e1; font-size: 12px;"><i class="fas fa-calendar-alt" style="color: #3b82f6; width: 20px;"></i> TA: 2026/2027</p>
            </div>
        </div>

        <div style="text-align: center; margin-top: 15px; padding: 12px 10px; background: rgba(15, 23, 42, 0.4); border-radius: 8px; border: 1px solid rgba(51, 65, 85, 0.5);">
            <div id="liveClock" style="color: #38bdf8; font-size: 22px; font-weight: bold; font-family: 'Courier New', Courier, monospace; letter-spacing: 2px; text-shadow: 0 0 10px rgba(56, 189, 248, 0.3); margin-bottom: 4px;">00:00:00</div>
            <div id="liveDate" style="color: #94a3b8; font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">Memuat tanggal...</div>
        </div>

        <div style="text-align: center; margin-top: 20px; margin-bottom: 10px;">
            <p style="color: #475569; font-size: 10px; font-weight: bold; letter-spacing: 1px;">PPDB ONLINE v1.0</p>
            <p style="color: #475569; font-size: 10px;">&copy; 2026 Kelompok 6 - arya fadhiil ramadhan</p>
        </div>
        <a href="{{ route('logout') }}" class="menu-item logout-btn" style="margin-top: auto;"><i class="fas fa-sign-out-alt"></i> Keluar (Logout)</a>
    </div>

    <div class="main-content">
        <div class="header">
            <div>
                <h1>@yield('page_heading')</h1>
                <p>@yield('page_description')</p>
            </div>
            <div class="header-actions">@yield('header_actions')</div>
        </div>
        @yield('content')
    </div>

    <script>
        function updateClock() {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('id-ID', { hour12: false, hour: '2-digit', minute: '2-digit', second: '2-digit' });
            const dateStr = now.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'short', day: 'numeric' });
            const clockEl = document.getElementById('liveClock');
            const dateEl = document.getElementById('liveDate');
            if(clockEl && dateEl) { clockEl.textContent = timeStr.replace(/\./g, ':'); dateEl.textContent = dateStr; }
        }
        setInterval(updateClock, 1000); updateClock();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
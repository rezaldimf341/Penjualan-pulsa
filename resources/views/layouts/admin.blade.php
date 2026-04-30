<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>🎛️ Admin Dashboard - PulsaKu</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #4361ee; --primary-dark: #3a56d4;
            --secondary: #3f37c9; --accent: #4cc9f0;
            --success: #4ade80; --warning: #f59e0b; --danger: #ef4444;
            --dark: #1e293b; --dark-light: #334155;
            --light: #f8fafc; --gray: #64748b; --gray-light: #e2e8f0;
            --gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --shadow: 0 4px 20px rgba(0,0,0,0.08);
            --shadow-lg: 0 10px 40px rgba(0,0,0,0.15);
            --radius: 12px; --radius-lg: 16px;
            --sidebar-width: 260px; --sidebar-collapsed: 70px;
            --header-height: 64px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #f1f5f9;
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            left: 0; top: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: white;
            border-right: 1px solid var(--gray-light);
            padding: 20px 16px;
            display: flex;
            flex-direction: column;
            z-index: 100;
            transition: width 0.3s ease;
        }

        .sidebar.collapsed { width: var(--sidebar-collapsed); }
        .sidebar.collapsed .nav-text,
        .sidebar.collapsed .logo-text,
        .sidebar.collapsed .user-info { display: none; }
        .sidebar.collapsed .nav-icon { margin: 0 auto; }
        .sidebar.collapsed .logo { justify-content: center; padding: 8px; }

        .sidebar-header {
            padding: 8px 12px 20px;
            border-bottom: 1px solid var(--gray-light);
            margin-bottom: 16px;
        }

        .logo {
            display: flex; align-items: center; gap: 10px;
            font-size: 1.3rem; font-weight: 700;
            background: var(--gradient);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            text-decoration: none;
            white-space: nowrap;
        }

        .logo i { font-size: 1.5rem; }

        .nav-menu { list-style: none; flex: 1; }
        .nav-item { margin-bottom: 4px; }

        .nav-link {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 16px;
            border-radius: var(--radius);
            color: var(--dark-light);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .nav-link:hover, .nav-link.active {
            background: var(--gradient);
            color: white;
        }

        .nav-link i { width: 20px; text-align: center; font-size: 1.1rem; }

        .sidebar-footer {
            padding-top: 16px;
            border-top: 1px solid var(--gray-light);
        }

        .user-info {
            display: flex; align-items: center; gap: 10px;
            padding: 10px;
            border-radius: var(--radius);
            background: var(--light);
        }

        .user-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: var(--gradient);
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 600; font-size: 0.9rem;
            flex-shrink: 0;
        }

        .user-name { font-weight: 600; font-size: 0.9rem; }
        .user-role { font-size: 0.8rem; color: var(--gray); }

        /* ===== MAIN CONTENT ===== */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            transition: margin-left 0.3s ease;
        }
        .sidebar.collapsed + .main-wrapper { margin-left: var(--sidebar-collapsed); }

        /* ===== HEADER ===== */
        .header {
            position: sticky; top: 0;
            height: var(--header-height);
            background: white;
            border-bottom: 1px solid var(--gray-light);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 24px;
            z-index: 90;
        }

        .header-left { display: flex; align-items: center; gap: 16px; }

        .toggle-sidebar {
            background: none; border: none;
            font-size: 1.3rem; color: var(--dark);
            cursor: pointer; padding: 8px;
            border-radius: var(--radius-sm);
            transition: background 0.2s;
        }
        .toggle-sidebar:hover { background: var(--gray-light); }

        .breadcrumb {
            display: flex; align-items: center; gap: 8px;
            font-size: 0.9rem; color: var(--gray);
        }
        .breadcrumb a { color: var(--primary); text-decoration: none; }
        .breadcrumb a:hover { text-decoration: underline; }

        .header-right { display: flex; align-items: center; gap: 12px; }

        .header-btn {
            width: 40px; height: 40px;
            border-radius: 50%;
            border: none; background: var(--light);
            color: var(--dark); font-size: 1.1rem;
            cursor: pointer; position: relative;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.2s;
        }
        .header-btn:hover { background: var(--gray-light); }
        .header-btn .badge {
            position: absolute; top: -4px; right: -4px;
            background: var(--danger); color: white;
            font-size: 0.7rem; padding: 2px 6px;
            border-radius: 10px; min-width: 18px; text-align: center;
        }

        .logout-btn {
            padding: 8px 16px;
            background: var(--danger); color: white;
            border: none; border-radius: var(--radius);
            font-weight: 500; cursor: pointer;
            display: flex; align-items: center; gap: 6px;
            transition: background 0.2s;
        }
        .logout-btn:hover { background: #dc2626; }

        /* ===== CONTENT AREA ===== */
        .content { padding: 24px; }

        .page-title {
            font-size: 1.5rem; font-weight: 700;
            margin-bottom: 20px; color: var(--dark);
        }

        /* ===== STATS CARDS ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            border-radius: var(--radius-lg);
            padding: 20px;
            box-shadow: var(--shadow);
            display: flex; align-items: center; gap: 16px;
        }

        .stat-icon {
            width: 50px; height: 50px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem; color: white;
            flex-shrink: 0;
        }
        .stat-icon.purple { background: var(--gradient); }
        .stat-icon.green { background: var(--success); }
        .stat-icon.orange { background: var(--warning); }
        .stat-icon.blue { background: var(--accent); }

        .stat-info h4 { font-size: 1.8rem; font-weight: 700; margin-bottom: 4px; }
        .stat-info p { color: var(--gray); font-size: 0.9rem; }

        /* ===== TABLES ===== */
        .card {
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            margin-bottom: 24px;
        }

        .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--gray-light);
            display: flex; justify-content: space-between; align-items: center;
            flex-wrap: wrap; gap: 12px;
        }

        .card-title { font-size: 1.1rem; font-weight: 600; }

        .card-actions { display: flex; gap: 8px; flex-wrap: wrap; }

        .btn {
            padding: 8px 16px;
            border-radius: var(--radius);
            border: none; font-weight: 500; font-size: 0.9rem;
            cursor: pointer; display: inline-flex; align-items: center; gap: 6px;
            transition: all 0.2s; text-decoration: none;
        }
        .btn-primary { background: var(--gradient); color: white; }
        .btn-primary:hover { opacity: 0.9; transform: translateY(-1px); }
        .btn-success { background: var(--success); color: white; }
        .btn-warning { background: var(--warning); color: white; }
        .btn-danger { background: var(--danger); color: white; }
        .btn-outline { background: transparent; border: 1px solid var(--gray-light); color: var(--dark); }
        .btn-outline:hover { background: var(--light); }

        .table-responsive { overflow-x: auto; }
        
        table { width: 100%; border-collapse: collapse; }
        
        th, td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid var(--gray-light);
        }
        
        th {
            background: var(--light);
            font-weight: 600;
            color: var(--dark-light);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        tr:hover { background: #f8fafc; }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-approved { background: #dcfce7; color: #166534; }
        .status-rejected { background: #fee2e2; color: #991b1b; }

        .action-btns { display: flex; gap: 6px; }
        .action-btn {
            width: 32px; height: 32px;
            border-radius: 8px; border: none;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: all 0.2s;
        }
        .action-btn.edit { background: #dbeafe; color: #1e40af; }
        .action-btn.edit:hover { background: #bfdbfe; }
        .action-btn.approve { background: #dcfce7; color: #166534; }
        .action-btn.approve:hover { background: #bbf7d0; }
        .action-btn.reject { background: #fee2e2; color: #991b1b; }
        .action-btn.reject:hover { background: #fecaca; }

        /* ===== MODAL ===== */
        .modal {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center; justify-content: center;
            padding: 20px;
        }
        .modal.active { display: flex; }

        .modal-content {
            background: white;
            border-radius: var(--radius-lg);
            width: 100%; max-width: 500px;
            max-height: 90vh; overflow-y: auto;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--gray-light);
            display: flex; justify-content: space-between; align-items: center;
        }
        .modal-title { font-size: 1.1rem; font-weight: 600; }
        .modal-close {
            background: none; border: none;
            font-size: 1.3rem; cursor: pointer; color: var(--gray);
        }
        .modal-close:hover { color: var(--dark); }

        .modal-body { padding: 20px; }

        .form-group { margin-bottom: 16px; }
        .form-group label {
            display: block; margin-bottom: 6px;
            font-weight: 500; font-size: 0.9rem;
        }
        .form-control {
            width: 100%; padding: 10px 14px;
            border: 2px solid var(--gray-light);
            border-radius: var(--radius);
            font-size: 1rem; font-family: inherit;
            transition: border-color 0.2s;
        }
        .form-control:focus {
            outline: none; border-color: var(--primary);
        }

        .modal-footer {
            padding: 16px 20px;
            border-top: 1px solid var(--gray-light);
            display: flex; justify-content: flex-end; gap: 10px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar { width: var(--sidebar-collapsed); }
            .sidebar .nav-text, .sidebar .logo-text, .sidebar .user-info { display: none; }
            .main-wrapper { margin-left: var(--sidebar-collapsed); }
            .header { padding: 0 16px; }
            .content { padding: 16px; }
            .card-header { flex-direction: column; align-items: flex-start; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 480px) {
            .stats-grid { grid-template-columns: 1fr; }
            table { font-size: 0.9rem; }
            th, td { padding: 10px 12px; }
            .action-btns { flex-direction: column; }
        }
    </style>
</head>
<body>
    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('admin.dashboard') }}" class="logo">
                <i class="fas fa-bolt"></i>
                <span class="logo-text">PulsaKu Admin</span>
            </a>
        </div>

        <ul class="nav-menu">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home nav-icon"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.prices.index') }}" class="nav-link {{ request()->routeIs('admin.prices.*') ? 'active' : '' }}">
                    <i class="fas fa-tag nav-icon"></i>
                    <span class="nav-text">Manajemen Harga</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.members.index') }}" class="nav-link {{ request()->routeIs('admin.members.*') ? 'active' : '' }}">
                    <i class="fas fa-users nav-icon"></i>
                    <span class="nav-text">Persetujuan Member</span>
                    @php $pending = \App\Models\Member::where('status', 'pending')->count(); @endphp
                    @if($pending > 0)
                        <span class="badge" style="margin-left:auto;background:var(--danger);color:white;padding:2px 8px;border-radius:10px;font-size:0.7rem;">{{ $pending }}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.portfolios.index') }}" class="nav-link {{ request()->routeIs('admin.portfolios.*') ? 'active' : '' }}">
                    <i class="fas fa-images nav-icon"></i>
                    <span class="nav-text">Portofolio</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.social.index') }}" class="nav-link {{ request()->routeIs('admin.social.*') ? 'active' : '' }}">
                    <i class="fas fa-link nav-icon"></i>
                    <span class="nav-text">Social Links</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="fas fa-chart-bar nav-icon"></i>
                    <span class="nav-text">Laporan</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="fas fa-cog nav-icon"></i>
                    <span class="nav-text">Pengaturan</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST" style="width:100%;">
                @csrf
                <button type="submit" class="nav-link" style="width:100%;background:none;border:none;color:var(--danger);cursor:pointer;">
                    <i class="fas fa-sign-out-alt nav-icon"></i>
                    <span class="nav-text">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN WRAPPER -->
    <div class="main-wrapper">
        <!-- HEADER -->
        <header class="header">
            <div class="header-left">
                <button class="toggle-sidebar" id="toggleSidebar" aria-label="Toggle sidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('admin.dashboard') }}">Admin</a>
                    <span>/</span>
                    <span>@yield('breadcrumb', 'Dashboard')</span>
                </nav>
            </div>
            <div class="header-right">
                <button class="header-btn" title="Notifikasi">
                    <i class="fas fa-bell"></i>
                    @php $alerts = 3; @endphp
                    @if($alerts > 0)
                        <span class="badge">{{ $alerts }}</span>
                    @endif
                </button>
                <button class="header-btn" title="Pesan">
                    <i class="fas fa-envelope"></i>
                </button>
                <div class="user-info">
                    <div class="user-avatar">{{ substr(Auth::user()->name ?? 'A', 0, 1) }}</div>
                    <div>
                        <div class="user-name">{{ Auth::user()->name ?? 'Admin' }}</div>
                        <div class="user-role">Super Admin</div>
                    </div>
                </div>
            </div>
        </header>

        <!-- CONTENT -->
        <main class="content">
            @yield('content')
        </main>
    </div>

    <!-- SCRIPTS -->
    <script>
        // Toggle Sidebar
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('toggleSidebar');
        
        toggleBtn?.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
        });

        // Modal Handler
        function openModal(modalId) {
            document.getElementById(modalId).classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
            document.body.style.overflow = '';
        }

        // Close modal on outside click
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });
        });

        // CSRF Token for AJAX
        document.querySelectorAll('form').forEach(form => {
            if (!form.querySelector('input[name="_token"]')) {
                const token = document.querySelector('meta[name="csrf-token"]').content;
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = '_token';
                input.value = token;
                form.appendChild(input);
            }
        });

        // Confirm Delete
        function confirmDelete(url, message = 'Yakin ingin menghapus?') {
            if (confirm(message)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = url;
                form.innerHTML = `
                    @csrf
                    @method('DELETE')
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
    
    @stack('scripts')
</body>
</html>
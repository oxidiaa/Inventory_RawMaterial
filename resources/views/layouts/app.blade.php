<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Inventory System') }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Feather Icons -->
    <script src="https://unpkg.com/feather-icons"></script>
    <style>
        :root {
            --bg-color: #f9fafb;
            --sidebar-bg: #ffffff;
            --sidebar-width: 240px;
            --sidebar-collapsed-width: 70px;
            --navbar-bg: #ffffff;
            --card-bg: #ffffff;
            --text-main: #6b7280;
            --text-bold: #374151;
            --border-color: #e5e7eb;
            --primary-color: #727cf5;
            --sidebar-hover: #f3f4f6;
            --active-bg: #eef2ff;
        }

        [data-theme="dark"] {
            --bg-color: #060c18;
            --sidebar-bg: #0c1427;
            --navbar-bg: #0c1427;
            --card-bg: #0c1427;
            --text-main: #9299a9;
            --text-bold: #e4e7ee;
            --border-color: #1a233a;
            --sidebar-hover: #162036;
            --active-bg: #162036;
        }

        body { font-family: 'Roboto', sans-serif; background-color: var(--bg-color); color: var(--text-main); margin: 0; display: flex; min-height: 100vh; transition: background-color 0.3s; }
        
        .sidebar { width: var(--sidebar-width); background-color: var(--sidebar-bg); border-right: 1px solid var(--border-color); position: fixed; height: 100vh; overflow-y: auto; z-index: 1000; transition: all 0.3s ease; }
        .sidebar.collapsed { width: var(--sidebar-collapsed-width); }
        
        .main-content { margin-left: var(--sidebar-width); flex: 1; display: flex; flex-direction: column; transition: all 0.3s ease; }
        .main-content.expanded { margin-left: var(--sidebar-collapsed-width); }
        
        .navbar { height: 65px; background-color: var(--navbar-bg); border-bottom: 1px solid var(--border-color); padding: 0 1.5rem; display: flex; align-items: center; justify-content: space-between; transition: all 0.3s ease; }
        
        .sidebar-header { padding: 1.5rem; border-bottom: 1px solid var(--border-color); font-weight: 700; font-size: 1.25rem; color: var(--primary-color); display: flex; align-items: center; gap: 10px; white-space: nowrap; overflow: hidden; }
        .sidebar.collapsed .sidebar-header span { display: none; }
        
        .sidebar-item { padding: 0.75rem 1.5rem; color: var(--text-main); text-decoration: none; display: flex; align-items: center; gap: 12px; transition: all 0.2s; border-left: 3px solid transparent; white-space: nowrap; }
        .sidebar-item:hover { background-color: var(--sidebar-hover); color: var(--primary-color); }
        .sidebar-item.active { background-color: var(--active-bg); color: var(--primary-color); border-left-color: var(--primary-color); font-weight: 500; }
        .sidebar.collapsed .sidebar-item span, .sidebar.collapsed .text-uppercase { display: none; }
        .sidebar.collapsed .sidebar-item { justify-content: center; padding: 0.75rem 0; border-left: none; }
        
        .content { padding: 1.5rem; flex: 1; }
        
        .card { background-color: var(--card-bg); border: none; box-shadow: 0 0 15px rgba(0,0,0,0.05); border-radius: 8px; margin-bottom: 1.5rem; transition: background-color 0.3s; }
        .card-header { background-color: transparent; border-bottom: 1px solid var(--border-color); padding: 1.25rem; font-weight: 600; color: var(--text-bold); }
        .table { color: var(--text-main); }
        .table thead th { background-color: var(--sidebar-hover); border-color: var(--border-color); color: var(--text-main); }
        .table td { border-color: var(--border-color); color: var(--text-main); }
        .text-dark { color: var(--text-bold) !important; }
        .bg-white { background-color: var(--card-bg) !important; }
        .border-top { border-color: var(--border-color) !important; }
        .bg-light { background-color: var(--sidebar-hover) !important; }
        
        .btn-theme-toggle, .btn-sidebar-toggle { cursor: pointer; color: var(--text-main); transition: color 0.2s; border: none; background: none; padding: 5px; display: flex; align-items: center; }
        .btn-theme-toggle:hover, .btn-sidebar-toggle:hover { color: var(--primary-color); }

        .footer { background-color: var(--navbar-bg) !important; border-top: 1px solid var(--border-color) !important; }
    </style>
    @stack('css')
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <i data-feather="box" style="min-width: 24px;"></i>
            <span>INVENTORY RM</span>
        </div>
        <div class="mt-3">
            <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i data-feather="home"></i> <span>Dashboard</span>
            </a>
            <a href="{{ route('materials.index') }}" class="sidebar-item {{ request()->routeIs('materials.*') ? 'active' : '' }}">
                <i data-feather="layers"></i> <span>Master Materials</span>
            </a>
            <div class="px-3 mt-4 mb-2 small text-uppercase text-muted fw-bold" style="letter-spacing: 1px;">Transactions</div>
            <a href="{{ route('incoming.index') }}" class="sidebar-item {{ request()->routeIs('incoming.index') ? 'active' : '' }}">
                <i data-feather="download"></i> <span>Kedatangan Item</span>
            </a>
            <a href="{{ route('outgoing.index') }}" class="sidebar-item {{ request()->routeIs('outgoing.index') ? 'active' : '' }}">
                <i data-feather="upload"></i> <span>Pengeluaran Item</span>
            </a>
            <div class="px-3 mt-4 mb-2 small text-uppercase text-muted fw-bold" style="letter-spacing: 1px;">Monitoring</div>
            <a href="{{ route('inventory.control') }}" class="sidebar-item {{ request()->routeIs('inventory.control') ? 'active' : '' }}">
                <i data-feather="activity"></i> <span>Stock Control</span>
            </a>
        </div>
    </div>

    <div class="main-content" id="main-content">
        <nav class="navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn-sidebar-toggle" id="sidebar-toggle">
                    <i data-feather="menu"></i>
                </button>
                <h5 class="mb-0 text-bold d-none d-sm-block">@yield('page_title', 'Dashboard')</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                <button class="btn-theme-toggle" id="theme-toggle">
                    <i data-feather="sun" id="theme-icon"></i>
                </button>
                <span class="text-muted d-none d-md-inline">Welcome, Admin</span>
                <img src="https://ui-avatars.com/api/?name=Admin&background=727cf5&color=fff" class="rounded-circle" width="35" alt="Avatar">
            </div>
        </nav>

        <div class="content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i data-feather="check-circle" class="me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i data-feather="alert-circle" class="me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>

        <footer class="footer mt-auto py-3 text-center text-muted small">
            &copy; 2026 Raw Material Inventory System. All rights reserved.
        </footer>
    </div>

    <!-- Bootstrap JS & Feather Icons -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        feather.replace();

        // Sidebar Toggle
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('main-content');
        const sidebarToggle = document.getElementById('sidebar-toggle');

        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
            
            // Save state
            localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed'));
        });

        // Theme Toggle
        const themeToggle = document.getElementById('theme-toggle');
        const themeIcon = document.getElementById('theme-icon');
        const htmlElement = document.documentElement;

        const toggleTheme = () => {
            const currentTheme = htmlElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            htmlElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        };

        const updateThemeIcon = (theme) => {
            if (theme === 'dark') {
                themeIcon.setAttribute('data-feather', 'moon');
            } else {
                themeIcon.setAttribute('data-feather', 'sun');
            }
            feather.replace();
        };

        themeToggle.addEventListener('click', toggleTheme);

        // Init State
        document.addEventListener('DOMContentLoaded', () => {
            // Load Sidebar State
            if (localStorage.getItem('sidebar-collapsed') === 'true') {
                sidebar.classList.add('collapsed');
                mainContent.classList.add('expanded');
            }

            // Load Theme State
            const savedTheme = localStorage.getItem('theme') || 'light';
            htmlElement.setAttribute('data-theme', savedTheme);
            updateThemeIcon(savedTheme);
        });
    </script>
    @stack('js')
</body>
</html>

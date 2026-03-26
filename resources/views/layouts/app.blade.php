<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Inventory System') }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Feather Icons -->
    <script src="https://unpkg.com/feather-icons"></script>
    <style>
        :root {
            --bg-color: #f8fafc;
            --sidebar-bg: #ffffff;
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 80px;
            --navbar-bg: rgba(255, 255, 255, 0.8);
            --card-bg: #ffffff;
            --text-main: #64748b;
            --text-bold: #1e293b;
            --border-color: #e2e8f0;
            --primary-color: #6366f1;
            --primary-light: #e0e7ff;
            --sidebar-hover: #f1f5f9;
            --active-bg: #eff6ff;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        }

        [data-theme="dark"] {
            --bg-color: #0f172a;
            --sidebar-bg: #1e293b;
            --navbar-bg: rgba(30, 41, 59, 0.8);
            --card-bg: #1e293b;
            --text-main: #94a3b8;
            --text-bold: #f1f5f9;
            --border-color: #334155;
            --sidebar-hover: #334155;
            --active-bg: #334155;
            --primary-light: rgba(99, 102, 241, 0.1);
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg-color); 
            color: var(--text-main); 
            margin: 0; 
            display: flex; 
            min-height: 100vh; 
            transition: var(--transition);
            -webkit-font-smoothing: antialiased;
        }
        
        .sidebar { 
            width: var(--sidebar-width); 
            background-color: var(--sidebar-bg); 
            border-right: 1px solid var(--border-color); 
            position: fixed; 
            height: 100vh; 
            overflow-y: auto; 
            z-index: 1000; 
            transition: var(--transition); 
            box-shadow: var(--shadow-sm);
        }
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: var(--border-color); border-radius: 10px; }
        .sidebar.collapsed { width: var(--sidebar-collapsed-width); }
        
        .main-content { 
            margin-left: var(--sidebar-width); 
            flex: 1; 
            display: flex; 
            flex-direction: column; 
            transition: var(--transition);
            min-height: 100vh;
        }
        .main-content.expanded { margin-left: var(--sidebar-collapsed-width); }
        
        .navbar { 
            height: 70px; 
            background-color: var(--navbar-bg); 
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border-color); 
            padding: 0 2rem; 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            position: sticky;
            top: 0;
            z-index: 999;
            transition: var(--transition); 
        }
        
        .sidebar-header { 
            padding: 2rem 1.5rem; 
            font-weight: 800; 
            font-size: 1.1rem; 
            color: var(--text-bold); 
            display: flex; 
            align-items: center; 
            gap: 12px; 
            letter-spacing: -0.025em;
            white-space: nowrap; 
            overflow: hidden; 
        }
        .sidebar-header i { color: var(--primary-color); }
        .sidebar.collapsed .sidebar-header span { display: none; }
        
        .sidebar-item { 
            padding: 0.75rem 1.25rem; 
            margin: 0.25rem 0.75rem;
            color: var(--text-main); 
            text-decoration: none; 
            display: flex; 
            align-items: center; 
            gap: 12px; 
            border-radius: 0.5rem;
            transition: var(--transition); 
            white-space: nowrap; 
        }
        .sidebar-item i { width: 1.25rem; height: 1.25rem; transition: var(--transition); }
        .sidebar-item:hover { background-color: var(--sidebar-hover); color: var(--primary-color); }
        .sidebar-item.active { 
            background-color: var(--primary-color); 
            color: #ffffff !important; 
            font-weight: 600; 
            box-shadow: 0 4px 6px -1px rgba(99, 102, 241, 0.4);
        }
        .sidebar-item.active i { color: #ffffff; }
        
        .sidebar.collapsed .sidebar-item span, .sidebar.collapsed .text-uppercase { display: none; }
        .sidebar.collapsed .sidebar-item { justify-content: center; padding: 0.75rem 0; margin: 0.25rem 1rem; }
        
        .content { padding: 2rem; flex: 1; }
        
        .card { 
            background-color: var(--card-bg); 
            border: 1px solid var(--border-color); 
            box-shadow: var(--shadow-sm); 
            border-radius: 1rem; 
            margin-bottom: 2rem; 
            transition: var(--transition); 
            overflow: hidden;
        }
        .card:hover { box-shadow: var(--shadow-md); border-color: var(--primary-color); }
        .card-header { 
            background-color: transparent; 
            border-bottom: 1px solid var(--border-color); 
            padding: 1.5rem; 
            font-weight: 600; 
            color: var(--text-bold); 
        }
        
        .table { margin-bottom: 0; }
        .table thead th { 
            background-color: var(--sidebar-hover); 
            border-bottom: 2px solid var(--border-color);
            color: var(--text-bold);
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 1rem 1.5rem;
        }
        .table td { 
            padding: 1.25rem 1.5rem;
            color: var(--text-main);
            vertical-align: middle;
            border-bottom: 1px solid var(--border-color);
        }
        .table tr:last-child td { border-bottom: none; }
        .table-hover tbody tr:hover { background-color: var(--sidebar-hover); }

        .btn { border-radius: 0.5rem; padding: 0.6rem 1.2rem; font-weight: 500; transition: var(--transition); }
        .btn-primary { background-color: var(--primary-color); border-color: var(--primary-color); }
        .btn-primary:hover { background-color: #4f46e5; border-color: #4f46e5; transform: translateY(-1px); box-shadow: var(--shadow-md); }
        
        .badge { padding: 0.5em 0.8em; font-weight: 500; border-radius: 2rem; }
        
        .form-control, .form-select { 
            border-radius: 0.5rem; 
            border-color: var(--border-color); 
            padding: 0.6rem 1rem; 
            background-color: var(--card-bg); 
            color: var(--text-bold);
            transition: var(--transition);
        }
        .form-control:focus, .form-select:focus { 
            border-color: var(--primary-color); 
            box-shadow: 0 0 0 2px var(--primary-light); 
            background-color: var(--card-bg); 
            color: var(--text-bold);
        }

        .btn-theme-toggle, .btn-sidebar-toggle { 
            cursor: pointer; 
            color: var(--text-main); 
            transition: var(--transition); 
            border: 1px solid var(--border-color); 
            background-color: var(--card-bg); 
            padding: 8px; 
            border-radius: 0.5rem;
            display: flex; 
            align-items: center; 
        }
        .btn-theme-toggle:hover, .btn-sidebar-toggle:hover { color: var(--primary-color); border-color: var(--primary-color); background-color: var(--sidebar-hover); }

        .footer { 
            background-color: var(--sidebar-bg) !important; 
            border-top: 1px solid var(--border-color) !important; 
            padding: 1.5rem 2rem !important; 
            color: var(--text-main);
            text-align: center;
        }

        .text-bold { color: var(--text-bold) !important; font-weight: 700; }
        .text-primary { color: var(--primary-color) !important; }
        
        /* Utility */
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); }
        [data-theme="dark"] .glass { background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(10px); }
    </style>
    @stack('css')
</head>
<body>
    @include('partials._sidebar')

    <div class="main-content" id="main-content">
        @include('partials._navbar')

        <div class="content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                    <div class="d-flex align-items-center">
                        <div class="bg-success text-white rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                            <i data-feather="check" style="width: 18px; height: 18px;"></i>
                        </div>
                        <div>
                            <strong>Success!</strong> {{ session('success') }}
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                    <div class="d-flex align-items-center">
                        <div class="bg-danger text-white rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                            <i data-feather="alert-octagon" style="width: 18px; height: 18px;"></i>
                        </div>
                        <div>
                            <strong>Error!</strong> {{ session('error') }}
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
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

        @include('partials._footer')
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

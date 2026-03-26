<nav class="navbar border-bottom sticky-top">
    <div class="d-flex align-items-center gap-3">
        <button class="btn-sidebar-toggle" id="sidebar-toggle">
            <i data-feather="menu"></i>
        </button>
        <div class="vr mx-1 d-none d-lg-block text-muted opacity-25" style="height: 24px;"></div>
        <h6 class="mb-0 text-bold d-none d-sm-block text-primary">@yield('page_title', 'Dashboard')</h6>
        <div class="d-none d-lg-flex align-items-center ms-2 bg-light rounded-pill px-3 py-1 border">
            <i data-feather="search" class="text-muted me-2" style="width: 14px; height: 14px;"></i>
            <input type="text" class="form-control border-0 bg-transparent py-0 px-0" style="font-size: 0.85rem; width: 180px; box-shadow: none;" placeholder="Search for items...">
        </div>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button class="btn-theme-toggle me-2" id="theme-toggle">
            <i data-feather="sun" id="theme-icon" style="width: 18px; height: 18px;"></i>
        </button>
        <div class="vr mx-2 d-none d-sm-block text-muted opacity-25" style="height: 24px;"></div>
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle gap-2" data-bs-toggle="dropdown">
                <div class="text-end d-none d-md-block">
                    <p class="mb-0 text-bold small" style="line-height: 1;">Admin User</p>
                    <small class="text-muted" style="font-size: 0.7rem;">Administrator</small>
                </div>
                <img src="https://ui-avatars.com/api/?name=Admin&background=6366f1&color=fff&bold=true" class="rounded-circle border" width="38" alt="Avatar">
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 mt-2">
                <li><a class="dropdown-item d-flex align-items-center gap-2 py-2" href="#"><i data-feather="user" style="width: 16px;"></i> Profile</a></li>
                <li><a class="dropdown-item d-flex align-items-center gap-2 py-2" href="#"><i data-feather="settings" style="width: 16px;"></i> Settings</a></li>
                <li><hr class="dropdown-divider opacity-50"></li>
                <li><a class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger" href="#"><i data-feather="log-out" style="width: 16px;"></i> Sign Out</a></li>
            </ul>
        </div>
    </div>
</nav>

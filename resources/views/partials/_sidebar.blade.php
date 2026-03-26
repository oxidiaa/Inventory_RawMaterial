<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="d-flex align-items-center justify-content-center bg-primary rounded-3 p-2 me-2" style="width: 35px; height: 35px;">
            <i data-feather="box" class="text-white" style="width: 20px; height: 20px;"></i>
        </div>
        <span class="fw-bold tracking-tight">INVENTORY <span class="text-primary">RM</span></span>
    </div>
    <div class="mt-3">
        <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i data-feather="home"></i> <span>Dashboard</span>
        </a>
        <a href="{{ route('materials.index') }}"
            class="sidebar-item {{ request()->routeIs('materials.*') ? 'active' : '' }}">
            <i data-feather="layers"></i> <span>Master Item</span>
        </a>
        <div class="px-3 mt-4 mb-2 small text-uppercase text-muted fw-bold" style="letter-spacing: 1px;">Stock</div>
        <a href="{{ route('incoming.index') }}"
            class="sidebar-item {{ request()->routeIs('incoming.index') ? 'active' : '' }}">
            <i data-feather="download"></i> <span>Stock Control</span>
        </a>
        <a href="{{ route('incoming.external') }}"
            class="sidebar-item {{ request()->routeIs('incoming.external') ? 'active' : '' }}">
            <i data-feather="external-link"></i> <span>Stock External</span>
        </a>
        <a href="{{ route('racking.index') }}"
            class="sidebar-item {{ request()->routeIs('racking.index') ? 'active' : '' }}">
            <i data-feather="grid"></i> <span>Racking</span>
        </a>
        <a href="{{ route('outgoing.index') }}"
            class="sidebar-item {{ request()->routeIs('outgoing.index') ? 'active' : '' }}">
            <i data-feather="upload"></i> <span>Pengeluaran Item</span>
        </a>
        <div class="px-3 mt-4 mb-2 small text-uppercase text-muted fw-bold" style="letter-spacing: 1px;">Laporan</div>
        <a href="{{ route('reports.production') }}"
            class="sidebar-item {{ request()->routeIs('reports.production') ? 'active' : '' }}">
            <i data-feather="activity"></i> <span>Laporan Produksi</span>
        </a>
        <a href="{{ route('reports.kmeans') }}"
            class="sidebar-item {{ request()->routeIs('reports.kmeans') ? 'active' : '' }}">
            <i data-feather="pie-chart"></i> <span>K-Means Clustering</span>
        </a>
    </div>
</div>
<nav class="sidebar bg-dark text-white">
    <!-- Encabezado con Logo -->
    <div class="sidebar-header d-flex align-items-center justify-content-center p-4">
        <img src="{{ asset('images/logo.png') }}" 
             alt="Logo {{ config('app.name') }}" 
             class="sidebar-logo me-2"
             style="height: 40px;">
        <h4 class="m-0">{{ config('app.name') }}</h4>
    </div>

    <!-- Menú de Navegación -->
    <ul class="nav flex-column px-3">
        <!-- Dashboard -->
        @can('view_dashboard')
        <li class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
            <a class="nav-link d-flex align-items-center" href="{{ route('dashboard') }}">
                <i class="fas fa-tachometer-alt me-3"></i>
                <span>Dashboard</span>
            </a>
        </li>
        @endcan

        <!-- Proyectos - Menú Desplegable -->
        @canany(['view_projects', 'create_projects', 'edit_projects'])
        <li class="nav-item {{ request()->is('proyectos*') ? 'active' : '' }}">
            <a class="nav-link d-flex align-items-center dropdown-toggle" 
               href="#projectsSubmenu" 
               data-bs-toggle="collapse">
                <i class="fas fa-folder me-3"></i>
                <span>Proyectos</span>
            </a>
            <ul class="collapse list-unstyled ps-5" id="projectsSubmenu">
                @can('view_projects')
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('projects.index') }}">Listado</a>
                </li>
                @endcan
                @can('create_projects')
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('projects.create') }}">Crear Nuevo</a>
                </li>
                @endcan
            </ul>
        </li>
        @endcanany

        <!-- Reportes -->
        @can('view_reports')
        <li class="nav-item {{ request()->is('reportes*') ? 'active' : '' }}">
            <a class="nav-link d-flex align-items-center" href="{{ route('reports.index') }}">
                <i class="fas fa-chart-bar me-3"></i>
                <span>Reportes</span>
            </a>
        </li>
        @endcan

        <!-- Monitor TV -->
        @can('view_tv')
        <li class="nav-item {{ request()->is('monitor-tv') ? 'active' : '' }}">
            <a class="nav-link d-flex align-items-center" href="{{ route('tv.monitor') }}">
                <i class="fas fa-tv me-3"></i>
                <span>Monitor TV</span>
            </a>
        </li>
        @endcan

        <!-- Administración (Solo admin) -->
        @role('admin')
        <li class="nav-item {{ request()->is('admin*') ? 'active' : '' }}">
            <a class="nav-link d-flex align-items-center dropdown-toggle" 
               href="#adminSubmenu" 
               data-bs-toggle="collapse">
                <i class="fas fa-cog me-3"></i>
                <span>Administración</span>
            </a>
            <ul class="collapse list-unstyled ps-5" id="adminSubmenu">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.users') }}">Usuarios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.parameters') }}">Parámetros</a>
                </li>
            </ul>
        </li>
        @endrole
    </ul>
</nav>

<style>
.sidebar {
    width: 280px;
    min-height: 100vh;
    transition: all 0.3s;
}

.sidebar-logo {
    transition: transform 0.3s;
}

.sidebar-logo:hover {
    transform: scale(1.05);
}

.nav-link {
    color: rgba(255, 255, 255, 0.8);
    border-left: 3px solid transparent;
    transition: all 0.3s;
    padding: 12px 15px;
    margin-bottom: 5px;
    border-radius: 4px;
}

.nav-link:hover, .nav-link.active {
    color: white;
    background-color: rgba(255, 255, 255, 0.1);
    border-left: 3px solid #3498db;
}

.nav-link i {
    width: 20px;
    text-align: center;
}

.collapse {
    padding-left: 15px;
}

.nav-item.active > .nav-link {
    font-weight: 600;
}
</style>
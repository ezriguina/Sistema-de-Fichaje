<aside class="sidebar no-print" id="sidebar">

    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        @include('componentes.logo', ['height' => 30]) <small>Admin</small>
    </a>

    <nav class="sidebar-nav">

        <div class="sidebar-title">General</div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="sidebar-title">Gestión</div>
        <a href="{{ route('admin.empresas.index') }}" class="sidebar-link {{ request()->routeIs('admin.empresas.*') ? 'active' : '' }}">
            <i class="bi bi-building"></i> Empresas
        </a>
        <a href="{{ route('admin.usuarios.index') }}" class="sidebar-link {{ request()->routeIs('admin.usuarios.*') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i> Usuarios
        </a>
        <a href="{{ route('admin.trabajadores.index') }}" class="sidebar-link {{ request()->routeIs('admin.trabajadores.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Trabajadores
        </a>
        <a href="{{ route('admin.horarios.index') }}" class="sidebar-link {{ request()->routeIs('admin.horarios.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-week"></i> Horarios
        </a>

        <div class="sidebar-title">Control</div>
        <a href="{{ route('admin.fichajes.index') }}" class="sidebar-link {{ request()->routeIs('admin.fichajes.*') ? 'active' : '' }}">
            <i class="bi bi-clock"></i> Fichajes
        </a>
        <a href="{{ route('admin.informes.index') }}" class="sidebar-link {{ request()->routeIs('admin.informes.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line"></i> Informes
        </a>

    </nav>

    <div class="sidebar-footer">
        <a href="{{ url('/') }}" class="sidebar-link mb-0">
            <i class="bi bi-house"></i> Ir a la web
        </a>
    </div>
</aside>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

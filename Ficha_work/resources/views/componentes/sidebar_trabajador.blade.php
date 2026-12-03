<aside class="sidebar no-print" id="sidebar">

    <a href="{{ route('trabajador.dashboard') }}" class="sidebar-brand">
        @include('componentes.logo', ['height' => 30])
    </a>

    <nav class="sidebar-nav">

        <div class="sidebar-title">Mi jornada</div>
        <a href="{{ route('trabajador.dashboard') }}" class="sidebar-link {{ request()->routeIs('trabajador.dashboard') ? 'active' : '' }}">
            <i class="bi bi-house-door"></i> Inicio
        </a>
        <a href="{{ route('trabajador.fichaje') }}" class="sidebar-link {{ request()->routeIs('trabajador.fichaje') ? 'active' : '' }}">
            <i class="bi bi-stopwatch"></i> Fichar
        </a>
        <a href="{{ route('trabajador.historial') }}" class="sidebar-link {{ request()->routeIs('trabajador.historial') ? 'active' : '' }}">
            <i class="bi bi-calendar-check"></i> Historial
        </a>

        <div class="sidebar-title">Gestiones</div>
        <a href="{{ route('trabajador.incidencias.index') }}" class="sidebar-link {{ request()->routeIs('trabajador.incidencias.*') ? 'active' : '' }}">
            <i class="bi bi-exclamation-circle"></i> Incidencias
        </a>
        <a href="{{ route('trabajador.perfil') }}" class="sidebar-link {{ request()->routeIs('trabajador.perfil') ? 'active' : '' }}">
            <i class="bi bi-person"></i> Mi perfil
        </a>

    </nav>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-link w-100 border-0 bg-transparent mb-0">
                <i class="bi bi-box-arrow-right"></i> Cerrar sesión
            </button>
        </form>
    </div>
</aside>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

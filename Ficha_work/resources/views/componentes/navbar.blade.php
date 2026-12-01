{{--
    Barra superior de los paneles.
    Uso: @include('componentes.navbar', ['role' => 'admin'])   // o 'trabajador'
--}}

@php
    $role = $role ?? 'admin';
    $userName = auth()->user()?->name ?? ($role === 'admin' ? 'Administrador' : 'Trabajador');
    $initials = collect(explode(' ', trim($userName)))
        ->filter()->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

<header class="topbar no-print">

    {{-- Boton menu (solo movil) --}}
    <button class="btn btn-light btn-icon d-lg-none" type="button" id="sidebarToggle" aria-label="Abrir menú">
        <i class="bi bi-list fs-5"></i>
    </button>

    <div class="me-auto">
        <div class="fw-bold">@yield('title', 'Panel')</div>
        <small class="text-muted d-none d-sm-block" id="topbarDate"></small>
    </div>

    {{-- Menu de usuario --}}
    <div class="dropdown">
        <button class="btn btn-light d-flex align-items-center gap-2 border" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="avatar" style="width:30px;height:30px;font-size:.7rem">{{ $initials }}</span>
            <span class="d-none d-sm-inline fw-semibold small">{{ $userName }}</span>
            <i class="bi bi-chevron-down small"></i>
        </button>

        <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2" style="min-width: 220px; border-radius: 12px;">
            <li class="px-3 py-2">
                <div class="fw-semibold">{{ $userName }}</div>
                <small class="text-muted">{{ $role === 'admin' ? 'Administrador' : 'Trabajador' }}</small>
            </li>
            <li><hr class="dropdown-divider"></li>

            @if ($role === 'trabajador')
                <li>
                    <a class="dropdown-item rounded-2" href="{{ route('trabajador.perfil') }}">
                        <i class="bi bi-person me-2"></i> Mi perfil
                    </a>
                </li>
            @endif

            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item rounded-2 text-danger">
                        <i class="bi bi-box-arrow-right me-2"></i> Cerrar sesión
                    </button>
                </form>
            </li>
        </ul>
    </div>
</header>

@push('scripts')
    <script>
        // Fecha actual en la barra superior
        (function () {
            const el = document.getElementById('topbarDate');
            if (!el) return;
            const texto = new Date().toLocaleDateString('es-ES', {
                weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
            });
            el.textContent = texto.charAt(0).toUpperCase() + texto.slice(1);
        })();

        // Abrir / cerrar el menu lateral en movil
        (function () {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggle = document.getElementById('sidebarToggle');
            if (!sidebar || !toggle) return;

            const cerrar = () => { sidebar.classList.remove('open'); backdrop.classList.remove('show'); };
            toggle.addEventListener('click', () => {
                sidebar.classList.toggle('open');
                backdrop.classList.toggle('show');
            });
            backdrop.addEventListener('click', cerrar);
        })();
    </script>
@endpush

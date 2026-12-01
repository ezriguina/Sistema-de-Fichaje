<!DOCTYPE html>
<html lang="es">

<head>
    {{-- Login y registro: sin valor SEO propio, pero los enlaces se siguen (follow) --}}
    @include('layouts._head', ['titleSuffix' => 'WorkTrack', 'robots' => 'noindex, follow'])
</head>

<body>

    <a href="#contenido" class="skip-link">Saltar al contenido</a>

    <div class="auth-wrapper">

        {{-- Panel izquierdo: marca (decorativo) --}}
        <aside class="auth-brand-panel" aria-label="Presentación de WorkTrack">
            <a href="{{ url('/') }}" class="brand" aria-label="WorkTrack, ir al inicio">
                <i class="bi bi-clock-history" aria-hidden="true"></i> WorkTrack
            </a>

            <div>
                <p class="h1 fw-bold mb-4" style="font-size:2.3rem;line-height:1.2;">Gestiona tu jornada.<br>Controla tu tiempo.</p>
                <ul class="p-0 m-0">
                    <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Fichajes de entrada, salida y pausas</li>
                    <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Historial de jornadas siempre a mano</li>
                    <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Informes e incidencias en un solo lugar</li>
                </ul>
            </div>

            <small class="opacity-75">&copy; {{ date('Y') }} WorkTrack. Gestión inteligente del tiempo.</small>
        </aside>

        {{-- Panel derecho: formulario --}}
        <main class="auth-form-panel" id="contenido" tabindex="-1">
            <div class="auth-form-box">

                {{-- Logo visible solo en movil (el panel de marca se oculta) --}}
                <a href="{{ url('/') }}" class="d-lg-none d-flex align-items-center gap-2 mb-4 text-decoration-none fw-bold fs-3 text-primary">
                    <i class="bi bi-clock-history" aria-hidden="true"></i> WorkTrack
                </a>

                @include('componentes.alert')

                @yield('content')

            </div>
        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/worktrack.js') }}"></script>
    @stack('scripts')
</body>

</html>

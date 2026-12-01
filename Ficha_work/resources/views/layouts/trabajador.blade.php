<!DOCTYPE html>
<html lang="es">

<head>
    @include('layouts._head', ['titleSuffix' => 'WorkTrack'])
</head>

<body>

    <a href="#contenido" class="skip-link">Saltar al contenido</a>

    <div class="app-shell">

        @include('componentes.sidebar_trabajador')

        <div class="app-main">

            @include('componentes.navbar', ['role' => 'trabajador'])

            <main class="app-content" id="contenido" tabindex="-1">
                @include('componentes.alert')

                @yield('content')
            </main>

            @include('componentes.footer')

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/worktrack.js') }}"></script>
    @stack('scripts')
</body>

</html>

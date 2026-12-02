@php
    $siteName = 'WorkTrack';
    $title = 'WorkTrack | Control horario y registro de jornada online para empresas';
    $description = 'Software de control horario: ficha entradas, salidas y pausas, gestiona trabajadores, horarios e incidencias y genera informes de jornada en minutos.';
    $canonical = url('/');

    /* Preguntas frecuentes: una sola fuente para el HTML y para los datos estructurados (FAQPage) */
    $faqs = [
        ['q' => '¿Qué es WorkTrack?',
         'a' => 'WorkTrack es una plataforma web de control horario. Permite a los trabajadores fichar su entrada, pausas y salida, y a la empresa gestionar plantillas, horarios, incidencias e informes desde un único panel.'],
        ['q' => '¿Cómo ficha un trabajador su jornada?',
         'a' => 'Desde su panel personal, con un solo clic: iniciar jornada, pausar y finalizar. El sistema calcula automáticamente el tiempo trabajado y lo guarda en su historial.'],
        ['q' => '¿Puedo ver los informes de horas de mis trabajadores?',
         'a' => 'Sí. El administrador dispone de informes mensuales por trabajador con días trabajados, horas realizadas frente a las esperadas e incidencias, y puede imprimirlos o guardarlos en PDF.'],
        ['q' => '¿Qué pasa si un trabajador olvida fichar?',
         'a' => 'Puede enviar una incidencia indicando el motivo y la hora correcta. La empresa la revisa y la aprueba o rechaza, y queda constancia de todo el proceso.'],
        ['q' => '¿Sirve para cumplir con el registro de jornada obligatorio?',
         'a' => 'WorkTrack facilita el registro diario de la jornada de cada trabajador, que es una obligación legal en España. Te recomendamos consultar con tu asesoría laboral los requisitos concretos de tu empresa.'],
        ['q' => '¿Puedo gestionar varias empresas y horarios distintos?',
         'a' => 'Sí. Puedes dar de alta varias empresas, definir turnos (mañana, tarde, jornada partida...) y asignar a cada trabajador el horario que le corresponde.'],
    ];

    /* Datos estructurados (JSON-LD) */
    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => $canonical . '#organization',
                'name' => $siteName,
                'url' => $canonical,
                'logo' => asset('favicon.svg'),
            ],
            [
                '@type' => 'WebSite',
                '@id' => $canonical . '#website',
                'url' => $canonical,
                'name' => $siteName,
                'inLanguage' => 'es-ES',
                'publisher' => ['@id' => $canonical . '#organization'],
            ],
            [
                '@type' => 'SoftwareApplication',
                'name' => $siteName,
                'description' => $description,
                'applicationCategory' => 'BusinessApplication',
                'operatingSystem' => 'Web',
                'inLanguage' => 'es-ES',
                'url' => $canonical,
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => array_map(fn ($f) => [
                    '@type' => 'Question',
                    'name' => $f['q'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
                ], $faqs),
            ],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- SEO básico --}}
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <link rel="canonical" href="{{ $canonical }}">
    <meta name="theme-color" content="#ff5a14">
    <meta name="application-name" content="{{ $siteName }}">

    {{-- Open Graph / redes sociales --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:locale" content="es_ES">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    {{-- TODO: crea public/img/og-cover.png (1200x630) y descomenta estas líneas para previsualizaciones al compartir:
    <meta property="og:image" content="{{ asset('img/og-cover.png') }}">
    <meta name="twitter:image" content="{{ asset('img/og-cover.png') }}"> --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">

    {{-- Rendimiento --}}
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/landing.css') }}" rel="stylesheet">

    {{-- Datos estructurados --}}
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
</head>

<body>

    <a href="#contenido" class="skip-link">Saltar al contenido</a>

    {{-- ===================== CABECERA ===================== --}}
    <header class="sticky-top">
        <nav class="navbar navbar-expand-lg site-nav" aria-label="Navegación principal">
            <div class="container">

                <a class="brand" href="{{ url('/') }}" aria-label="WorkTrack, inicio">
                    <i class="bi bi-clock-history" aria-hidden="true"></i> WorkTrack
                </a>

                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                    aria-controls="menu" aria-expanded="false" aria-label="Abrir menú">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="menu">
                    <ul class="navbar-nav mx-auto gap-lg-1">
                        <li class="nav-item"><a class="nav-link" href="#funcionalidades">Funcionalidades</a></li>
                        <li class="nav-item"><a class="nav-link" href="#como-funciona">Cómo funciona</a></li>
                        <li class="nav-item"><a class="nav-link" href="#para-quien">Para quién</a></li>
                        <li class="nav-item"><a class="nav-link" href="#preguntas-frecuentes">Preguntas frecuentes</a></li>
                    </ul>

                    <div class="d-flex flex-column flex-lg-row gap-2 mt-3 mt-lg-0">
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary">Iniciar sesión</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Crear cuenta</a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main id="contenido">

        {{-- ===================== HERO ===================== --}}
        <section class="hero" aria-labelledby="titulo-hero">
            <div class="container">
                <div class="row align-items-center g-5">

                    <div class="col-lg-5">
                        <span class="pill"><i class="bi bi-lightning-charge-fill" aria-hidden="true"></i> Control horario inteligente</span>

                        <h1 class="mt-4" id="titulo-hero">
                            Control horario y registro de jornada <span>simple y sin papeles</span>
                        </h1>

                        <p class="lead mt-4">
                            WorkTrack ayuda a las empresas a gestionar trabajadores, fichajes, horarios e incidencias
                            desde un único panel, y permite a cada empleado fichar en un clic.
                        </p>

                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a href="{{ route('register') }}" class="btn btn-primary btn-xl">
                                Empieza ahora <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </a>
                            <a href="#funcionalidades" class="btn btn-outline-dark btn-xl">Ver funcionalidades</a>
                        </div>

                        <ul class="trust">
                            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Fichaje en un clic</li>
                            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Informes automáticos</li>
                            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Desde cualquier dispositivo</li>
                        </ul>
                    </div>

                                        {{-- Composición de dispositivos (decorativa, salvo la tableta que es una demo) --}}
                    <div class="col-lg-7">
                        <div class="device-stack">

                            {{-- Navegador: hojas de horas --}}
                            <div class="device browser" aria-hidden="true">
                                <div class="browser-bar">
                                    <span class="b-dot" style="background:#ff5a14"></span>
                                    <span class="b-dot" style="background:#1496ff"></span>
                                    <span class="b-dot" style="background:#22b24c"></span>
                                    <span class="browser-url">worktrack.app/admin/fichajes</span>
                                </div>
                                <div class="browser-body">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                        <strong class="fs-5 me-1">Hojas de horas</strong>
                                        <span class="pill-btn blue">Archivar</span>
                                        <span class="pill-btn green">Añadir día</span>
                                        <span class="pill-btn orange">Exportar</span>
                                        <span class="pill-btn gray">Filtrar</span>
                                    </div>
                                    <table class="mock-table">
                                        <thead><tr><th>Empleado</th><th>Día</th><th>Total</th><th class="in">Entrada</th><th class="out">Salida</th></tr></thead>
                                        <tbody>
                                            <tr><td>Soler, Marta</td><td>Lun</td><td>8 h</td><td class="in">08:15</td><td class="out">16:15</td></tr>
                                            <tr><td>Navarro, Pablo</td><td>Mar</td><td>8 h</td><td class="in">09:00</td><td class="out">17:00</td></tr>
                                            <tr><td>Torres, Ana</td><td>Mié</td><td>8 h</td><td class="in">09:00</td><td class="out">17:00</td></tr>
                                            <tr><td>Pérez, Javier</td><td>Jue</td><td>8 h</td><td class="in">09:00</td><td class="out">17:00</td></tr>
                                        </tbody>
                                        <tfoot>
                                            <tr><td colspan="2">Total</td><td colspan="3"><span>32 horas</span> <span class="pill-btn orange ms-2">Enviar a nómina</span></td></tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>

                            {{-- Tableta: fichaje (demo interactiva) --}}
                            <div class="device tablet" role="region" aria-label="Demostración de fichaje">
                                <div class="text-center">
                                    <span class="clock-badge" aria-hidden="true"><i class="bi bi-clock"></i></span>
                                    <p class="tablet-date mb-0" id="fechaDemo"></p>
                                    <p class="tablet-time" id="horaDemo" role="timer" aria-live="off">--:--</p>
                                    <p class="fw-bold fs-5 mb-2">Número de empleado</p>
                                    <div class="tablet-input" aria-hidden="true">041</div>
                                    <button type="button" class="btn btn-primary btn-xl w-100 mt-3" id="btnFichar">Fichar entrada</button>
                                    <p class="small text-muted-wt mt-2 mb-0" id="mensajeDemo" role="status">Demo interactiva</p>
                                </div>
                            </div>

                            {{-- Móvil: resumen --}}
                            <div class="device phone" aria-hidden="true">
                                <div class="phone-notch"></div>
                                <p class="small fw-bold mb-1">Horas trabajadas</p>
                                <div class="donut" style="--p: 80; --size: 110px;">
                                    <div><div class="donut-value" style="font-size:1.6rem">80</div><div class="donut-label">total</div></div>
                                </div>
                                <p class="small fw-bold mt-3 mb-1">Quién está dentro</p>
                                <div class="d-flex gap-3 small">
                                    <span><span class="dot-in"></span> 18 dentro</span>
                                    <span><span class="dot-out"></span> 5 fuera</span>
                                </div>
                                <p class="small fw-bold mt-3 mb-1">Ausencias</p>
                                <div class="row g-1 text-center">
                                    <div class="col-4"><div class="tile tile-orange py-2"><div class="fw-bold">10</div><div style="font-size:.6rem">Pend.</div></div></div>
                                    <div class="col-4"><div class="tile tile-red py-2"><div class="fw-bold">5</div><div style="font-size:.6rem">Hoy</div></div></div>
                                    <div class="col-4"><div class="tile tile-blue py-2"><div class="fw-bold">10</div><div style="font-size:.6rem">Sem.</div></div></div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- ===================== FUNCIONALIDADES ===================== --}}
        <section class="section" id="funcionalidades" aria-labelledby="titulo-funcionalidades">
            <div class="container">

                <div class="text-center mb-5">
                    <h2 class="section-title" id="titulo-funcionalidades">Todo lo que necesitas para controlar la jornada</h2>
                    <p class="section-sub mt-3">Herramientas pensadas para empresas y trabajadores, sin complicaciones.</p>
                </div>

                <div class="row g-4">
                    @php
                        $features = [
                            ['bi-clock', 'Control de fichajes', 'Registra entradas, salidas y pausas con un clic y consulta el tiempo trabajado en cada jornada.'],
                            ['bi-people', 'Gestión de trabajadores', 'Administra plantilla, cargos, datos de contacto y estado de cada empleado desde un solo lugar.'],
                            ['bi-calendar-week', 'Horarios y turnos', 'Define turnos de mañana, tarde o jornada partida y asígnalos a cada trabajador.'],
                            ['bi-exclamation-circle', 'Gestión de incidencias', 'Los trabajadores comunican olvidos o errores y la empresa los aprueba o rechaza.'],
                            ['bi-bar-chart-line', 'Informes de horas', 'Resúmenes mensuales con horas trabajadas frente a esperadas, listos para imprimir o guardar en PDF.'],
                            ['bi-building', 'Multiempresa', 'Organiza varias empresas, usuarios y trabajadores dentro de la misma plataforma.'],
                        ];
                    @endphp

                    @foreach ($features as [$icon, $name, $text])
                        <div class="col-md-6 col-lg-4">
                            <article class="feature-card">
                                <div class="feature-icon"><i class="bi {{ $icon }}" aria-hidden="true"></i></div>
                                <h3 class="h5 fw-bold">{{ $name }}</h3>
                                <p>{{ $text }}</p>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===================== CÓMO FUNCIONA ===================== --}}
        <section class="section section-alt" id="como-funciona" aria-labelledby="titulo-pasos">
            <div class="container">

                <div class="text-center mb-5">
                    <h2 class="section-title" id="titulo-pasos">Empieza a controlar la jornada en 3 pasos</h2>
                    <p class="section-sub mt-3">Sin instalaciones ni hardware: solo necesitas un navegador.</p>
                </div>

                <ol class="row g-4 list-unstyled mb-0">
                    <li class="col-md-4 text-center">
                        <span class="step-number">1</span>
                        <h3 class="h5 fw-bold">Crea tu cuenta</h3>
                        <p class="text-muted-wt">Regístrate y da de alta tu empresa, tus horarios y a tus trabajadores.</p>
                    </li>
                    <li class="col-md-4 text-center">
                        <span class="step-number">2</span>
                        <h3 class="h5 fw-bold">Tus empleados fichan</h3>
                        <p class="text-muted-wt">Cada trabajador registra su entrada, pausas y salida desde su panel.</p>
                    </li>
                    <li class="col-md-4 text-center">
                        <span class="step-number">3</span>
                        <h3 class="h5 fw-bold">Consulta los informes</h3>
                        <p class="text-muted-wt">Revisa horas, incidencias y resúmenes mensuales cuando los necesites.</p>
                    </li>
                </ol>
            </div>
        </section>

        {{-- ===================== PARA QUIÉN ===================== --}}
        <section class="section" id="para-quien" aria-labelledby="titulo-audiencia">
            <div class="container">

                <div class="text-center mb-5">
                    <h2 class="section-title" id="titulo-audiencia">Una herramienta para empresas y trabajadores</h2>
                </div>

                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="audience-card">
                            <div class="feature-icon"><i class="bi bi-briefcase" aria-hidden="true"></i></div>
                            <h3 class="h4 fw-bold">Para la empresa</h3>
                            <ul>
                                <li><i class="bi bi-check2-circle" aria-hidden="true"></i> Visión en tiempo real de quién está fichando</li>
                                <li><i class="bi bi-check2-circle" aria-hidden="true"></i> Control de horarios, turnos y plantilla</li>
                                <li><i class="bi bi-check2-circle" aria-hidden="true"></i> Informes mensuales listos para tu asesoría</li>
                                <li><i class="bi bi-check2-circle" aria-hidden="true"></i> Menos papeleo y menos errores</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="audience-card">
                            <div class="feature-icon"><i class="bi bi-person-check" aria-hidden="true"></i></div>
                            <h3 class="h4 fw-bold">Para el trabajador</h3>
                            <ul>
                                <li><i class="bi bi-check2-circle" aria-hidden="true"></i> Fichaje rápido desde el móvil o el ordenador</li>
                                <li><i class="bi bi-check2-circle" aria-hidden="true"></i> Historial claro de todas sus jornadas</li>
                                <li><i class="bi bi-check2-circle" aria-hidden="true"></i> Solicitud de correcciones en pocos clics</li>
                                <li><i class="bi bi-check2-circle" aria-hidden="true"></i> Transparencia sobre sus horas trabajadas</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===================== FAQ ===================== --}}
        <section class="section section-alt" id="preguntas-frecuentes" aria-labelledby="titulo-faq">
            <div class="container" style="max-width: 820px;">

                <div class="text-center mb-5">
                    <h2 class="section-title" id="titulo-faq">Preguntas frecuentes</h2>
                    <p class="section-sub mt-3">Resolvemos las dudas más habituales sobre el control horario.</p>
                </div>

                <div class="accordion" id="faq">
                    @foreach ($faqs as $i => $faq)
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="faq-h{{ $i }}">
                                <button class="accordion-button {{ $i === 0 ? '' : 'collapsed' }}" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faq-c{{ $i }}"
                                    aria-expanded="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="faq-c{{ $i }}">
                                    {{ $faq['q'] }}
                                </button>
                            </h3>
                            <div id="faq-c{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}"
                                aria-labelledby="faq-h{{ $i }}" data-bs-parent="#faq">
                                <div class="accordion-body">{{ $faq['a'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===================== CTA FINAL ===================== --}}
        <section class="section" aria-labelledby="titulo-cta">
            <div class="container">
                <div class="cta text-center">
                    <h2 class="fw-bold display-6" id="titulo-cta">Tu tiempo merece una mejor gestión</h2>
                    <p class="mt-3 mb-4 mx-auto" style="max-width: 560px;">
                        Organiza las jornadas de tu equipo con una plataforma sencilla, clara y eficiente.
                    </p>
                    <a href="{{ route('register') }}" class="btn btn-light btn-xl text-primary">
                        Crear mi cuenta <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </section>

    </main>

    {{-- ===================== FOOTER ===================== --}}
    <footer class="site-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <a class="brand" href="{{ url('/') }}"><i class="bi bi-clock-history" aria-hidden="true"></i> WorkTrack</a>
                    <p class="mt-3 mb-0" style="max-width: 360px;">
                        Plataforma de control horario y registro de jornada para empresas y trabajadores.
                    </p>
                </div>

                <nav class="col-6 col-lg-3" aria-label="Producto">
                    <h2>Producto</h2>
                    <ul>
                        <li><a href="#funcionalidades">Funcionalidades</a></li>
                        <li><a href="#como-funciona">Cómo funciona</a></li>
                        <li><a href="#para-quien">Para quién</a></li>
                        <li><a href="#preguntas-frecuentes">Preguntas frecuentes</a></li>
                    </ul>
                </nav>

                <nav class="col-6 col-lg-4" aria-label="Cuenta">
                    <h2>Tu cuenta</h2>
                    <ul>
                        <li><a href="{{ route('login') }}">Iniciar sesión</a></li>
                        <li><a href="{{ route('register') }}">Crear cuenta</a></li>
                    </ul>
                </nav>
            </div>

            <hr class="border-secondary my-4">
            <p class="small mb-0 text-center">&copy; {{ date('Y') }} WorkTrack. Gestión inteligente del tiempo.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        /* Demo de la tableta: hora en vivo y fichaje de entrada / salida */
        (function () {
            const hora = document.getElementById('horaDemo');
            const fecha = document.getElementById('fechaDemo');
            const boton = document.getElementById('btnFichar');
            const mensaje = document.getElementById('mensajeDemo');
            let dentro = false;

            const dos = (n) => String(n).padStart(2, '0');

            function reloj() {
                const d = new Date();
                hora.textContent = dos(d.getHours()) + ':' + dos(d.getMinutes()) + ':' + dos(d.getSeconds());
                fecha.textContent = d.toLocaleDateString('es-ES', { day: 'numeric', month: 'long', year: 'numeric' }).toUpperCase();
            }
            reloj();
            setInterval(reloj, 1000);

            boton.addEventListener('click', function () {
                const d = new Date();
                const hhmm = dos(d.getHours()) + ':' + dos(d.getMinutes());
                dentro = !dentro;
                boton.textContent = dentro ? 'Fichar salida' : 'Fichar entrada';
                boton.classList.toggle('btn-primary', !dentro);
                boton.classList.toggle('btn-red', dentro);
                mensaje.textContent = (dentro ? 'Entrada registrada a las ' : 'Salida registrada a las ') + hhmm;
            });
        })();
    </script>
</body>

</html>

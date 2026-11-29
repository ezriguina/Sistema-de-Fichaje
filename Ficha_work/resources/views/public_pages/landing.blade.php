
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>WorkTrack | Control horario inteligente</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f8fafc;
            color: #172033;
        }

        .navbar {
            background: white;
            padding: 18px 0;
        }

        .navbar-brand {
            font-size: 25px;
            font-weight: 800;
            color: #635bff;
        }

        .nav-link {
            color: #64748b;
            font-weight: 500;
        }

        .btn-primary {
            background: #635bff;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
        }

        .btn-primary:hover {
            background: #5148e5;
        }

        .hero {
            padding: 100px 0;
            background: linear-gradient(135deg, #f1f0ff, #ffffff);
        }

        .hero h1 {
            font-size: 55px;
            font-weight: 800;
            line-height: 1.15;
        }

        .hero h1 span {
            color: #635bff;
        }

        .hero p {
            color: #64748b;
            font-size: 18px;
            line-height: 1.8;
        }

        .timer-card {
            background: white;
            border-radius: 24px;
            padding: 35px;
            box-shadow: 0 20px 60px rgba(99, 91, 255, 0.12);
            border: 1px solid #edf0f7;
        }

        .timer {
            font-size: 48px;
            font-weight: 800;
            letter-spacing: 3px;
            color: #172033;
        }

        .status {
            background: #f1f0ff;
            color: #635bff;
            padding: 8px 15px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
        }

        .section {
            padding: 80px 0;
        }

        .section-title {
            font-size: 36px;
            font-weight: 800;
        }

        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 18px;
            border: 1px solid #edf0f7;
            height: 100%;
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.06);
        }

        .feature-icon {
            width: 55px;
            height: 55px;
            background: #f1f0ff;
            color: #635bff;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin-bottom: 20px;
        }

        .feature-card p {
            color: #64748b;
        }

        .cta {
            background: #635bff;
            color: white;
            border-radius: 25px;
            padding: 65px 30px;
        }

        .cta p {
            color: #e0deff;
        }

        footer {
            background: white;
            padding: 30px 0;
            color: #64748b;
        }

        @media (max-width: 768px) {
            .hero {
                padding: 65px 0;
            }

            .hero h1 {
                font-size: 38px;
            }

            .timer {
                font-size: 35px;
            }

            .section-title {
                font-size: 29px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg sticky-top border-bottom">
        <div class="container">

            <a class="navbar-brand" href="/">
                <i class="bi bi-clock-history"></i>
                WorkTrack
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">

                <ul class="navbar-nav mx-auto gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link" href="#inicio">Inicio</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#funcionalidades">Funcionalidades</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#sobre">Sobre WorkTrack</a>
                    </li>
                </ul>

                <div class="d-flex gap-2">
                    <a href="/login" class="btn btn-outline-secondary rounded-3">
                        Iniciar sesión
                    </a>

                    <a href="/registro" class="btn btn-primary">
                        Crear cuenta
                    </a>
                </div>

            </div>
        </div>
    </nav>


    <section class="hero" id="inicio">

        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-6">

                    <span class="status">
                        <i class="bi bi-lightning-charge"></i>
                        Control horario inteligente
                    </span>

                    <h1 class="mt-4">
                        Gestiona tu jornada.
                        <span>Controla tu tiempo.</span>
                    </h1>

                    <p class="mt-4">
                        WorkTrack es una plataforma diseñada para empresas
                        que quieren gestionar sus trabajadores, controlar
                        los fichajes y organizar sus jornadas laborales
                        de forma sencilla y eficiente.
                    </p>

                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="/registro" class="btn btn-primary">
                            Empieza ahora
                            <i class="bi bi-arrow-right"></i>
                        </a>

                        <a href="#funcionalidades" class="btn btn-outline-dark rounded-3 px-4 py-3">
                            Descubrir funcionalidades
                        </a>
                    </div>

                    <div class="mt-4 text-secondary small">
                        <i class="bi bi-shield-check text-primary"></i>
                        Control horario · Gestión de trabajadores · Informes
                    </div>

                </div>


                <div class="col-lg-6">

                    <div class="timer-card">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h5 class="fw-bold mb-1">Mi jornada</h5>
                                <small class="text-secondary">Panel de trabajador</small>
                            </div>

                            <span class="status" id="estado">
                                Jornada pendiente
                            </span>
                        </div>

                        <div class="text-center py-4">

                            <p class="text-secondary mb-2">
                                Tiempo trabajado
                            </p>

                            <div class="timer" id="cronometro">
                                00:00:00
                            </div>

                            <p class="text-secondary mt-2">
                                <i class="bi bi-clock"></i>
                                Cronómetro de jornada
                            </p>

                        </div>

                        <div class="d-grid gap-2">

                            <button class="btn btn-primary" id="btnEntrada">
                                <i class="bi bi-play-circle"></i>
                                Iniciar jornada
                            </button>

                            <button class="btn btn-outline-danger rounded-3" id="btnSalida" disabled>
                                <i class="bi bi-stop-circle"></i>
                                Finalizar jornada
                            </button>

                        </div>

                        <div class="alert alert-light mt-4 mb-0 text-center small">
                            Demo visual del sistema de fichaje
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <section class="section" id="sobre">

        <div class="container text-center">

            <span class="status">Una forma más sencilla de trabajar</span>

            <h2 class="section-title mt-3">
                Todo el control de tu empresa en un solo lugar
            </h2>

            <p class="text-secondary mt-3 mx-auto" style="max-width: 700px;">
                WorkTrack centraliza la información laboral para que
                empresas y trabajadores puedan consultar sus jornadas,
                gestionar incidencias y mantener un control organizado
                del tiempo de trabajo.
            </p>

        </div>

    </section>


    <section class="section bg-white" id="funcionalidades">

        <div class="container">

            <div class="text-center mb-5">
                <h2 class="section-title">
                    Funcionalidades principales
                </h2>

                <p class="text-secondary">
                    Herramientas diseñadas para mejorar la gestión diaria.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-clock"></i>
                        </div>

                        <h5 class="fw-bold">Control de fichajes</h5>

                        <p>
                            Registra entradas, salidas y pausas
                            de forma organizada.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-people"></i>
                        </div>

                        <h5 class="fw-bold">Gestión de trabajadores</h5>

                        <p>
                            Administra empleados, perfiles y
                            datos laborales desde el panel.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-calendar-check"></i>
                        </div>

                        <h5 class="fw-bold">Historial de jornadas</h5>

                        <p>
                            Consulta las jornadas registradas
                            y revisa el tiempo trabajado.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-exclamation-circle"></i>
                        </div>

                        <h5 class="fw-bold">Gestión de incidencias</h5>

                        <p>
                            Comunica olvidos de fichaje y
                            solicita correcciones justificadas.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-bar-chart"></i>
                        </div>

                        <h5 class="fw-bold">Informes y estadísticas</h5>

                        <p>
                            Visualiza resúmenes de actividad
                            y datos de las jornadas laborales.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-building"></i>
                        </div>

                        <h5 class="fw-bold">Gestión empresarial</h5>

                        <p>
                            Organiza usuarios y trabajadores
                            dentro de la empresa.
                        </p>
                    </div>
                </div>

            </div>

        </div>

    </section>


    <section class="section">

        <div class="container">

            <div class="cta text-center">

                <h2 class="fw-bold">
                    Tu tiempo merece una mejor gestión
                </h2>

                <p class="mt-3">
                    Empieza a organizar las jornadas laborales
                    con una plataforma sencilla y eficiente.
                </p>

                <a href="/registro" class="btn btn-light mt-3 px-4 py-3 rounded-3 fw-semibold">
                    Crear mi cuenta
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

        </div>

    </section>


    <footer>

        <div class="container">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">

                <div class="fw-bold">
                    <i class="bi bi-clock-history text-primary"></i>
                    WorkTrack
                </div>

                <p class="mb-0 small">
                    © 2026 WorkTrack. Gestión inteligente del tiempo.
                </p>

            </div>

        </div>

    </footer>


    <script>
        const cronometro = document.getElementById('cronometro');
        const estado = document.getElementById('estado');
        const btnEntrada = document.getElementById('btnEntrada');
        const btnSalida = document.getElementById('btnSalida');

        let intervalo = null;
        let inicio = null;

        function mostrarTiempo() {
            const tiempo = Math.floor((Date.now() - inicio) / 1000);

            const horas = Math.floor(tiempo / 3600);
            const minutos = Math.floor((tiempo % 3600) / 60);
            const segundos = tiempo % 60;

            cronometro.textContent =
                String(horas).padStart(2, '0') + ':' +
                String(minutos).padStart(2, '0') + ':' +
                String(segundos).padStart(2, '0');
        }

        btnEntrada.addEventListener('click', function () {
            inicio = Date.now();

            estado.textContent = 'Jornada activa';
            btnEntrada.disabled = true;
            btnSalida.disabled = false;

            intervalo = setInterval(mostrarTiempo, 1000);
        });

        btnSalida.addEventListener('click', function () {
            clearInterval(intervalo);

            estado.textContent = 'Jornada finalizada';
            btnEntrada.disabled = false;
            btnSalida.disabled = true;
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

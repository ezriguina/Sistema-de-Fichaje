@extends('layouts.trabajador')

@section('title', 'Fichar')

@section('content')

    @php
        // $estado: sin_iniciar | activa | pausa
        $etiquetas = [
            'sin_iniciar' => ['Jornada sin iniciar', 'secondary', ''],
            'activa'      => ['Jornada en curso', 'success', 'active'],
            'pausa'       => ['En pausa', 'warning', 'paused'],
        ];
        [$textoEstado, $claseEstado, $claseAnillo] = $etiquetas[$estado] ?? $etiquetas['sin_iniciar'];
    @endphp

    <div class="page-header">
        <div>
            <h1>Fichar</h1>
            <p>Registra tu entrada, pausas y salida.</p>
        </div>
    </div>

    <div class="row g-3">

        {{-- Reloj y botones --}}
        <div class="col-lg-7">
            <div class="wt-card clock-card h-100">

                <span class="clock-badge" aria-hidden="true"><i class="bi bi-clock"></i></span>

                <p class="clock-date mb-1" id="fechaActual"></p>
                <div class="clock-time" id="reloj" aria-live="off">00:00:00</div>

                <div class="d-flex justify-content-center align-items-center gap-2 my-4">
                    <span class="clock-ring {{ $claseAnillo }}"></span>
                    <span class="badge-soft {{ $claseEstado }}">{{ $textoEstado }}</span>
                </div>

                <div class="row g-2 justify-content-center">
                    @if ($estado === 'sin_iniciar')
                        <div class="col-sm-8">
                            <form method="POST" action="{{ route('trabajador.fichaje.entrada') }}">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-fichar w-100">
                                    <i class="bi bi-play-circle"></i> Iniciar jornada
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="col-sm-6">
                            <form method="POST" action="{{ route('trabajador.fichaje.pausa') }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary btn-fichar w-100">
                                    @if ($estado === 'pausa')
                                        <i class="bi bi-play-fill"></i> Reanudar
                                    @else
                                        <i class="bi bi-pause-circle"></i> Pausar
                                    @endif
                                </button>
                            </form>
                        </div>
                        <div class="col-sm-6">
                            <form method="POST" action="{{ route('trabajador.fichaje.salida') }}"
                                onsubmit="return confirm('¿Finalizar la jornada de hoy?')">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-fichar w-100">
                                    <i class="bi bi-stop-circle"></i> Finalizar
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

            </div>
        </div>

        {{-- Actividad de hoy --}}
        <div class="col-lg-5">
            <div class="wt-card h-100">
                <div class="wt-card-header"><h2>Actividad de hoy</h2></div>
                <div class="wt-card-body">
                    @if ($eventosHoy->isEmpty())
                        <div class="empty-state py-4">
                            <i class="bi bi-hourglass-split"></i>
                            <p class="mb-0 mt-2">Todavía no has fichado hoy.</p>
                        </div>
                    @else
                        <ul class="timeline">
                            @foreach ($eventosHoy as $evento)
                                <li class="{{ $evento->tipo === 'in' ? '' : $evento->tipo }}">
                                    <div class="fw-semibold">{{ $evento->texto }}</div>
                                    <small class="text-muted">{{ $evento->hora }}</small>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <div class="alert alert-light border mt-4 mb-0 small">
                        <i class="bi bi-calendar-check text-primary"></i>
                        Tu horario: <strong>{{ $perfil->horario }}</strong>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection

@push('scripts')
    <script>
        // Reloj en vivo (hora del navegador)
        (function () {
            const reloj = document.getElementById('reloj');
            const fecha = document.getElementById('fechaActual');

            function actualizar() {
                const ahora = new Date();
                reloj.textContent = ahora.toLocaleTimeString('es-ES', { hour12: false });
                const texto = ahora.toLocaleDateString('es-ES', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
                fecha.textContent = texto.charAt(0).toUpperCase() + texto.slice(1);
            }

            actualizar();
            setInterval(actualizar, 1000);
        })();
    </script>
@endpush

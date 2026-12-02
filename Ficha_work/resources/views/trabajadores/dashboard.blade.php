@extends('layouts.trabajador')

@section('title', 'Inicio')

@section('content')

    <div class="page-header">
        <div>
            <h1>Hola, {{ explode(' ', $perfil->nombre)[0] }} 👋</h1>
            <p>Este es el resumen de tu jornada.</p>
        </div>
        <a href="{{ route('trabajador.fichaje') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-stopwatch"></i> Ir a fichar
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            @include('componentes.card_statics', ['title' => 'Horas hoy', 'value' => $resumen['horas_hoy'], 'icon' => 'bi-sun', 'color' => 'purple'])
        </div>
        <div class="col-sm-6 col-xl-3">
            @include('componentes.card_statics', ['title' => 'Horas esta semana', 'value' => $resumen['horas_semana'], 'icon' => 'bi-calendar-week', 'color' => 'green'])
        </div>
        <div class="col-sm-6 col-xl-3">
            @include('componentes.card_statics', ['title' => 'Horas este mes', 'value' => $resumen['horas_mes'], 'icon' => 'bi-calendar-month', 'color' => 'blue'])
        </div>
        <div class="col-sm-6 col-xl-3">
            @include('componentes.card_statics', ['title' => 'Incidencias pendientes', 'value' => $resumen['incidencias_pendientes'], 'icon' => 'bi-exclamation-circle', 'color' => 'orange'])
        </div>
    </div>

    <div class="row g-3">

        <div class="col-xl-8">
            <div class="wt-card h-100">
                <div class="wt-card-header">
                    <h2>Mis últimos fichajes</h2>
                    <a href="{{ route('trabajador.historial') }}" class="btn btn-sm btn-outline-primary">Ver historial</a>
                </div>
                <div class="table-responsive">
                    <table class="table wt-table">
                        <thead><tr><th>Fecha</th><th>Entrada</th><th>Salida</th><th>Total</th><th>Estado</th></tr></thead>
                        <tbody>
                            @forelse ($ultimosFichajes as $fichaje)
                                <tr>
                                    <td><span class="fw-semibold">{{ $fichaje->fecha }}</span> <small class="text-muted d-block">{{ $fichaje->dia }}</small></td>
                                    <td class="t-in">{{ $fichaje->entrada }}</td>
                                    <td class="t-out">{{ $fichaje->salida }}</td>
                                    <td class="fw-semibold">{{ $fichaje->total }}</td>
                                    <td>@include('componentes.badge', ['status' => $fichaje->estado])</td>
                                </tr>
                            @empty
                                <tr><td colspan="5"><div class="empty-state"><i class="bi bi-clock"></i><p class="mb-0 mt-2">Todavía no tienes fichajes.</p></div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="wt-card mb-3">
                <div class="wt-card-header"><h2>Horas de la semana</h2></div>
                <div class="wt-card-body">
                    <div class="donut" style="--p: {{ $resumen['semana_porcentaje'] }}" role="img"
                        aria-label="{{ $resumen['horas_semana'] }} trabajadas de {{ $resumen['semana_objetivo'] }} horas">
                        <div>
                            <div class="donut-value">{{ $resumen['semana_porcentaje'] }}%</div>
                            <div class="donut-label">{{ $resumen['horas_semana'] }} / {{ $resumen['semana_objetivo'] }} h</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="wt-card mb-3">
                <div class="wt-card-header"><h2>Mi horario</h2></div>
                <div class="wt-card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon purple"><i class="bi bi-calendar-check"></i></div>
                        <div>
                            <div class="fw-semibold">{{ $perfil->horario }}</div>
                            <small class="text-muted">{{ $perfil->empresa }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="wt-card">
                <div class="wt-card-header"><h2>¿Algún problema?</h2></div>
                <div class="wt-card-body">
                    <p class="text-muted small">Si olvidaste fichar o te equivocaste, envía una incidencia para que se corrija.</p>
                    <a href="{{ route('trabajador.incidencias.create') }}" class="btn btn-outline-primary w-100">
                        <i class="bi bi-plus-lg"></i> Nueva incidencia
                    </a>
                </div>
            </div>
        </div>

    </div>

@endsection

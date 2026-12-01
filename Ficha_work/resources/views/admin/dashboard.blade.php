@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    <div class="page-header">
        <div>
            <h1>Panel de control</h1>
            <p>Resumen de la actividad de hoy.</p>
        </div>
        <a href="{{ route('admin.trabajadores.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nuevo trabajador
        </a>
    </div>

    {{-- Estadisticas --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            @include('componentes.card_statics', [
                'title' => 'Trabajadores',
                'value' => $stats['trabajadores'],
                'icon' => 'bi-people',
                'color' => 'purple',
                'detail' => '+3 este mes',
            ])
        </div>
        <div class="col-sm-6 col-xl-3">
            @include('componentes.card_statics', [
                'title' => 'Fichando ahora',
                'value' => $stats['fichando_ahora'],
                'icon' => 'bi-play-circle',
                'color' => 'green',
                'detail' => 'Jornadas activas',
            ])
        </div>
        <div class="col-sm-6 col-xl-3">
            @include('componentes.card_statics', [
                'title' => 'Incidencias abiertas',
                'value' => $stats['incidencias'],
                'icon' => 'bi-exclamation-triangle',
                'color' => 'orange',
                'detail' => 'Pendientes de revisar',
            ])
        </div>
        <div class="col-sm-6 col-xl-3">
            @include('componentes.card_statics', [
                'title' => 'Empresas',
                'value' => $stats['empresas'],
                'icon' => 'bi-building',
                'color' => 'blue',
            ])
        </div>
    </div>

    <div class="row g-3">

        {{-- Ultimos fichajes --}}
        <div class="col-xl-8">
            <div class="wt-card h-100">
                <div class="wt-card-header">
                    <h2>Últimos fichajes</h2>
                    <a href="{{ route('admin.fichajes.index') }}" class="btn btn-sm btn-outline-primary">Ver todos</a>
                </div>

                <div class="table-responsive">
                    <table class="table wt-table">
                        <thead>
                            <tr>
                                <th>Trabajador</th>
                                <th>Fecha</th>
                                <th>Entrada</th>
                                <th>Salida</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($ultimosFichajes as $fichaje)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="avatar">{{ mb_substr($fichaje->trabajador, 0, 1) }}</span>
                                            <a href="{{ route('admin.fichajes.show', $fichaje->id) }}" class="fw-semibold text-decoration-none text-dark">
                                                {{ $fichaje->trabajador }}
                                            </a>
                                        </div>
                                    </td>
                                    <td>{{ $fichaje->fecha }}</td>
                                    <td>{{ $fichaje->entrada }}</td>
                                    <td>{{ $fichaje->salida }}</td>
                                    <td>@include('componentes.badge', ['status' => $fichaje->estado])</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state"><i class="bi bi-clock"></i><p class="mb-0 mt-2">Aún no hay fichajes.</p></div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Accesos rapidos --}}
        <div class="col-xl-4">
            <div class="wt-card h-100">
                <div class="wt-card-header"><h2>Accesos rápidos</h2></div>
                <div class="wt-card-body d-grid gap-2">
                    <a href="{{ route('admin.empresas.create') }}" class="btn btn-light text-start border">
                        <i class="bi bi-building text-primary me-2"></i> Añadir empresa
                    </a>
                    <a href="{{ route('admin.usuarios.create') }}" class="btn btn-light text-start border">
                        <i class="bi bi-person-plus text-primary me-2"></i> Crear usuario
                    </a>
                    <a href="{{ route('admin.horarios.create') }}" class="btn btn-light text-start border">
                        <i class="bi bi-calendar-plus text-primary me-2"></i> Definir horario
                    </a>
                    <a href="{{ route('admin.informes.index') }}" class="btn btn-light text-start border">
                        <i class="bi bi-bar-chart-line text-primary me-2"></i> Ver informes
                    </a>
                </div>
            </div>
        </div>

    </div>

@endsection

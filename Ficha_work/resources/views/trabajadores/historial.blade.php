@extends('layouts.trabajador')

@section('title', 'Historial')

@section('content')

    <div class="page-header">
        <div>
            <h1>Mi historial</h1>
            <p>Consulta tus jornadas registradas.</p>
        </div>
    </div>

    <div class="wt-card mb-3">
        <form method="GET" action="{{ route('trabajador.historial') }}" class="wt-card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="mes" class="form-label">Mes</label>
                    <input type="month" id="mes" name="mes" value="{{ request('mes', '2026-11') }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="estado" class="form-label">Estado</label>
                    <select id="estado" name="estado" class="form-select">
                        <option value="">Todos</option>
                        @foreach (['Completo', 'En curso', 'Incidencia'] as $opcion)
                            <option value="{{ $opcion }}" @selected(request('estado') === $opcion)>{{ $opcion }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-gray"><i class="bi bi-funnel"></i> Filtrar</button>
                </div>
            </div>
        </form>
    </div>

    <div class="wt-card">
        <div class="wt-card-header"><h2>Jornadas ({{ count($fichajes) }})</h2></div>
        <div class="table-responsive">
            <table class="table wt-table">
                <thead>
                    <tr><th>Fecha</th><th>Entrada</th><th>Salida</th><th>Pausa</th><th>Total</th><th>Estado</th><th class="text-end">Acciones</th></tr>
                </thead>
                <tbody>
                    @forelse ($fichajes as $fichaje)
                        <tr>
                            <td><span class="fw-semibold">{{ $fichaje->fecha }}</span> <small class="text-muted d-block">{{ $fichaje->dia }}</small></td>
                            <td class="t-in">{{ $fichaje->entrada }}</td>
                            <td class="t-out">{{ $fichaje->salida }}</td>
                            <td>{{ $fichaje->pausa }}</td>
                            <td class="fw-semibold">{{ $fichaje->total }}</td>
                            <td>@include('componentes.badge', ['status' => $fichaje->estado])</td>
                            <td class="text-end">
                                @if ($fichaje->estado === 'Incidencia')
                                    <a href="{{ route('trabajador.incidencias.create') }}" class="btn btn-sm btn-outline-primary">Reportar</a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="empty-state"><i class="bi bi-calendar-check"></i><p class="mb-0 mt-2">No hay jornadas en este periodo.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection

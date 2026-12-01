@extends('layouts.admin')

@section('title', 'Informes')

@section('content')

    <div class="page-header">
        <div>
            <h1>Informes</h1>
            <p>Resumen mensual de horas por trabajador.</p>
        </div>
    </div>

    {{-- Filtros --}}
    <div class="wt-card mb-3">
        <form method="GET" action="{{ route('admin.informes.index') }}" class="wt-card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="mes" class="form-label">Mes</label>
                    <input type="month" id="mes" name="mes" value="{{ request('mes', '2026-11') }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label for="buscar" class="form-label">Trabajador</label>
                    <div class="input-icon">
                        <i class="bi bi-search"></i>
                        <input type="search" id="buscar" name="buscar" value="{{ request('buscar') }}" class="form-control" placeholder="Nombre del trabajador">
                    </div>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i> Filtrar</button>
                </div>
            </div>
        </form>
    </div>

    <div class="wt-card">
        <div class="wt-card-header">
            <h2>Resumen ({{ count($informes) }})</h2>
            <button type="button" class="btn btn-sm btn-outline-primary no-print" onclick="window.print()">
                <i class="bi bi-printer"></i> Imprimir
            </button>
        </div>

        <div class="table-responsive">
            <table class="table wt-table">
                <thead>
                    <tr>
                        <th>Trabajador</th>
                        <th>Periodo</th>
                        <th>Días</th>
                        <th style="min-width:200px;">Horas</th>
                        <th>Incidencias</th>
                        <th class="text-end no-print">Informe</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($informes as $informe)
                        @php $porcentaje = min(100, round(($informe->horas / max($informe->esperadas, 1)) * 100)); @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar">{{ mb_substr($informe->trabajador, 0, 1) }}</span>
                                    <span class="fw-semibold">{{ $informe->trabajador }}</span>
                                </div>
                            </td>
                            <td>{{ $informe->periodo }}</td>
                            <td>{{ $informe->dias }}</td>
                            <td>
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="fw-semibold">{{ $informe->horas }} h</span>
                                    <span class="text-muted">de {{ $informe->esperadas }} h</span>
                                </div>
                                <div class="progress" role="progressbar" aria-valuenow="{{ $porcentaje }}" aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar" style="width: {{ $porcentaje }}%"></div>
                                </div>
                            </td>
                            <td>
                                @if ($informe->incidencias > 0)
                                    <span class="badge-soft warning">{{ $informe->incidencias }}</span>
                                @else
                                    <span class="badge-soft success">0</span>
                                @endif
                            </td>
                            <td class="text-end no-print">
                                <a href="{{ route('admin.informes.show', $informe->id) }}" class="btn btn-light btn-icon border" title="Ver informe"><i class="bi bi-file-earmark-text"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="empty-state"><i class="bi bi-bar-chart-line"></i><p class="mb-0 mt-2">No hay datos para este periodo.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection

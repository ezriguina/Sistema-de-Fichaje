@extends('layouts.admin')

@section('title', 'Fichajes')

@section('content')

    <div class="page-header">
        <div>
            <h1>Fichajes</h1>
            <p>Registro de entradas y salidas de todos los trabajadores.</p>
        </div>
    </div>

    {{-- Filtros --}}
    <div class="wt-card mb-3">
        <form method="GET" action="{{ route('admin.fichajes.index') }}" class="wt-card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="buscar" class="form-label">Trabajador</label>
                    <div class="input-icon">
                        <i class="bi bi-search"></i>
                        <input type="search" id="buscar" name="buscar" value="{{ request('buscar') }}" class="form-control" placeholder="Nombre del trabajador">
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="desde" class="form-label">Desde</label>
                    <input type="date" id="desde" name="desde" value="{{ request('desde') }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="hasta" class="form-label">Hasta</label>
                    <input type="date" id="hasta" name="hasta" value="{{ request('hasta') }}" class="form-control">
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-gray"><i class="bi bi-funnel"></i> Filtrar</button>
                </div>
            </div>
        </form>
    </div>

    <div class="wt-card">
        <div class="wt-card-header"><h2>Registros ({{ count($fichajes) }})</h2></div>

        <div class="table-responsive">
            <table class="table wt-table">
                <thead>
                    <tr>
                        <th>Trabajador</th>
                        <th>Empresa</th>
                        <th>Fecha</th>
                        <th>Entrada</th>
                        <th>Salida</th>
                        <th>Pausa</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th class="text-end">Detalle</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($fichajes as $fichaje)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar">{{ mb_substr($fichaje->trabajador, 0, 1) }}</span>
                                    <span class="fw-semibold">{{ $fichaje->trabajador }}</span>
                                </div>
                            </td>
                            <td>{{ $fichaje->empresa }}</td>
                            <td>{{ $fichaje->fecha }}</td>
                            <td class="t-in">{{ $fichaje->entrada }}</td>
                            <td class="t-out">{{ $fichaje->salida }}</td>
                            <td>{{ $fichaje->pausa }}</td>
                            <td class="fw-semibold">{{ $fichaje->total }}</td>
                            <td>@include('componentes.badge', ['status' => $fichaje->estado])</td>
                            <td class="text-end">
                                <a href="{{ route('admin.fichajes.show', $fichaje->id) }}" class="btn btn-light btn-icon border" title="Ver detalle"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9"><div class="empty-state"><i class="bi bi-clock"></i><p class="mb-0 mt-2">No se encontraron fichajes.</p></div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection

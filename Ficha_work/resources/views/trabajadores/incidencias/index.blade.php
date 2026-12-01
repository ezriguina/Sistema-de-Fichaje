@extends('layouts.trabajador')

@section('title', 'Incidencias')

@section('content')

    <div class="page-header">
        <div>
            <h1>Mis incidencias</h1>
            <p>Solicitudes de corrección de tus fichajes.</p>
        </div>
        <a href="{{ route('trabajador.incidencias.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nueva incidencia
        </a>
    </div>

    <div class="wt-card">
        <div class="table-responsive">
            <table class="table wt-table">
                <thead>
                    <tr><th>Tipo</th><th>Fecha</th><th>Descripción</th><th>Estado</th></tr>
                </thead>
                <tbody>
                    @forelse ($incidencias as $incidencia)
                        <tr>
                            <td class="fw-semibold text-nowrap">{{ $incidencia->tipo }}</td>
                            <td class="text-nowrap">{{ $incidencia->fecha }}</td>
                            <td class="text-muted">{{ $incidencia->descripcion }}</td>
                            <td>@include('componentes.badge', ['status' => $incidencia->estado])</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <i class="bi bi-check2-circle"></i>
                                    <p class="mb-0 mt-2">No tienes incidencias. ¡Todo en orden!</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection

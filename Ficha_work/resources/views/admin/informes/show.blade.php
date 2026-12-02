@extends('layouts.admin')

@section('title', 'Informe')

@section('content')

    <div class="page-header">
        <div>
            <nav aria-label="breadcrumb" class="no-print">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.informes.index') }}">Informes</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detalle</li>
                </ol>
            </nav>
            <h1>Informe de {{ $informe->trabajador }}</h1>
            <p>{{ $informe->periodo }}</p>
        </div>
        <div class="d-flex gap-2 no-print">
            <button type="button" class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer"></i> Imprimir / PDF</button>
            <a href="{{ route('admin.informes.index') }}" class="btn btn-gray">Volver</a>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-sm-6 col-xl-3">
            @include('componentes.card_statics', ['title' => 'Días trabajados', 'value' => $informe->dias, 'icon' => 'bi-calendar-check', 'color' => 'purple'])
        </div>
        <div class="col-sm-6 col-xl-3">
            @include('componentes.card_statics', ['title' => 'Horas trabajadas', 'value' => $informe->horas . ' h', 'icon' => 'bi-clock', 'color' => 'green'])
        </div>
        <div class="col-sm-6 col-xl-3">
            @include('componentes.card_statics', ['title' => 'Horas esperadas', 'value' => $informe->esperadas . ' h', 'icon' => 'bi-bullseye', 'color' => 'blue'])
        </div>
        <div class="col-sm-6 col-xl-3">
            @include('componentes.card_statics', ['title' => 'Incidencias', 'value' => $informe->incidencias, 'icon' => 'bi-exclamation-circle', 'color' => 'orange'])
        </div>
    </div>

    <div class="wt-card">
        <div class="wt-card-header"><h2>Detalle de jornadas</h2></div>
        <div class="table-responsive">
            <table class="table wt-table">
                <thead>
                    <tr><th>Fecha</th><th>Día</th><th>Entrada</th><th>Salida</th><th>Pausa</th><th>Total</th><th>Estado</th></tr>
                </thead>
                <tbody>
                    @forelse ($fichajes as $fichaje)
                        <tr>
                            <td>{{ $fichaje->fecha }}</td>
                            <td>{{ $fichaje->dia }}</td>
                            <td class="t-in">{{ $fichaje->entrada }}</td>
                            <td class="t-out">{{ $fichaje->salida }}</td>
                            <td>{{ $fichaje->pausa }}</td>
                            <td class="fw-semibold">{{ $fichaje->total }}</td>
                            <td>@include('componentes.badge', ['status' => $fichaje->estado])</td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="empty-state"><i class="bi bi-calendar"></i><p class="mb-0 mt-2">Sin jornadas en este periodo.</p></div></td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5">Total del periodo</td>
                        <td colspan="2">
                            <div class="d-flex align-items-center justify-content-between gap-3">
                                <span>{{ $informe->horas }} horas</span>
                                <button type="button" class="btn btn-primary btn-sm no-print" onclick="window.print()">
                                    <i class="bi bi-download"></i> Exportar
                                </button>
                            </div>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

@endsection

@extends('layouts.admin')

@section('title', $trabajador->nombre)

@section('content')

    <div class="page-header">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.trabajadores.index') }}">Trabajadores</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ficha</li>
                </ol>
            </nav>
            <h1>{{ $trabajador->nombre }}</h1>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.trabajadores.edit', $trabajador->id) }}" class="btn btn-blue"><i class="bi bi-pencil"></i> Editar</a>
            <a href="{{ route('admin.trabajadores.index') }}" class="btn btn-gray">Volver</a>
        </div>
    </div>

    <div class="row g-3">

        <div class="col-lg-4">
            <div class="wt-card text-center mb-3">
                <div class="wt-card-body">
                    <span class="avatar avatar-lg mb-3">{{ mb_substr($trabajador->nombre, 0, 1) }}</span>
                    <h2 class="h5 fw-bold mb-1">{{ $trabajador->nombre }}</h2>
                    <p class="text-muted mb-3">{{ $trabajador->cargo }}</p>
                    @include('componentes.badge', ['status' => $trabajador->estado])
                </div>
            </div>

            <div class="wt-card">
                <div class="wt-card-header"><h2>Datos de contacto</h2></div>
                <div class="wt-card-body">
                    <dl class="detail-list mb-0">
                        <dt>Correo</dt><dd>{{ $trabajador->email }}</dd>
                        <dt>Teléfono</dt><dd>{{ $trabajador->telefono }}</dd>
                        <dt>DNI / NIE</dt><dd class="mb-0">{{ $trabajador->dni }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="wt-card mb-3">
                <div class="wt-card-header"><h2>Datos laborales</h2></div>
                <div class="wt-card-body">
                    <dl class="detail-list row mb-0">
                        <div class="col-sm-6"><dt>Empresa</dt><dd>{{ $trabajador->empresa }}</dd></div>
                        <div class="col-sm-6"><dt>Horario</dt><dd>{{ $trabajador->horario }}</dd></div>
                        <div class="col-sm-6"><dt>Cargo</dt><dd class="mb-0">{{ $trabajador->cargo }}</dd></div>
                        <div class="col-sm-6"><dt>Fecha de alta</dt><dd class="mb-0">{{ $trabajador->fecha_alta }}</dd></div>
                    </dl>
                </div>
            </div>

            <div class="wt-card">
                <div class="wt-card-header"><h2>Últimos fichajes</h2></div>
                <div class="table-responsive">
                    <table class="table wt-table">
                        <thead><tr><th>Fecha</th><th>Entrada</th><th>Salida</th><th>Total</th><th>Estado</th></tr></thead>
                        <tbody>
                            @forelse ($fichajes as $fichaje)
                                <tr>
                                    <td>{{ $fichaje->fecha }}</td>
                                    <td class="t-in">{{ $fichaje->entrada }}</td>
                                    <td class="t-out">{{ $fichaje->salida }}</td>
                                    <td>{{ $fichaje->total }}</td>
                                    <td>@include('componentes.badge', ['status' => $fichaje->estado])</td>
                                </tr>
                            @empty
                                <tr><td colspan="5"><div class="empty-state"><i class="bi bi-clock"></i><p class="mb-0 mt-2">Sin fichajes.</p></div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

@endsection

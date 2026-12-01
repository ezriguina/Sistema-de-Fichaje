@extends('layouts.admin')

@section('title', $empresa->nombre)

@section('content')

    <div class="page-header">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.empresas.index') }}">Empresas</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detalle</li>
                </ol>
            </nav>
            <h1>{{ $empresa->nombre }}</h1>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.empresas.edit', $empresa->id) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Editar</a>
            <a href="{{ route('admin.empresas.index') }}" class="btn btn-light border">Volver</a>
        </div>
    </div>

    <div class="row g-3">

        <div class="col-lg-5">
            <div class="wt-card">
                <div class="wt-card-header"><h2>Datos de la empresa</h2> @include('componentes.badge', ['status' => $empresa->estado])</div>
                <div class="wt-card-body">
                    <dl class="detail-list mb-0">
                        <dt>CIF</dt><dd>{{ $empresa->cif }}</dd>
                        <dt>Correo</dt><dd>{{ $empresa->email }}</dd>
                        <dt>Teléfono</dt><dd>{{ $empresa->telefono }}</dd>
                        <dt>Dirección</dt><dd>{{ $empresa->direccion }}</dd>
                        <dt>Sector</dt><dd class="mb-0">{{ $empresa->sector }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="wt-card">
                <div class="wt-card-header">
                    <h2>Trabajadores ({{ $empresa->trabajadores }})</h2>
                    <a href="{{ route('admin.trabajadores.index') }}" class="btn btn-sm btn-outline-primary">Ver todos</a>
                </div>
                <div class="table-responsive">
                    <table class="table wt-table">
                        <thead><tr><th>Nombre</th><th>Cargo</th><th>Estado</th></tr></thead>
                        <tbody>
                            @forelse ($trabajadores as $trabajador)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="avatar">{{ mb_substr($trabajador->nombre, 0, 1) }}</span>
                                            <a href="{{ route('admin.trabajadores.show', $trabajador->id) }}" class="fw-semibold text-decoration-none text-dark">{{ $trabajador->nombre }}</a>
                                        </div>
                                    </td>
                                    <td>{{ $trabajador->cargo }}</td>
                                    <td>@include('componentes.badge', ['status' => $trabajador->estado])</td>
                                </tr>
                            @empty
                                <tr><td colspan="3"><div class="empty-state"><i class="bi bi-people"></i><p class="mb-0 mt-2">Sin trabajadores.</p></div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

@endsection

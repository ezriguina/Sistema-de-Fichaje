@extends('layouts.admin')

@section('title', 'Empresas')

@section('content')

    <div class="page-header">
        <div>
            <h1>Empresas</h1>
            <p>Gestiona las empresas registradas en la plataforma.</p>
        </div>
        <a href="{{ route('admin.empresas.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nueva empresa
        </a>
    </div>

    <div class="wt-card">

        <div class="wt-card-header">
            <h2>Listado ({{ count($empresas) }})</h2>
            <div class="input-icon" style="min-width: 260px;">
                <i class="bi bi-search"></i>
                <input type="search" class="form-control form-control-sm" placeholder="Buscar empresa..." data-table-filter="#tablaEmpresas" aria-label="Buscar empresa">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table wt-table" id="tablaEmpresas">
                <thead>
                    <tr>
                        <th>Empresa</th>
                        <th>CIF</th>
                        <th>Sector</th>
                        <th>Trabajadores</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($empresas as $empresa)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar"><i class="bi bi-building"></i></span>
                                    <div>
                                        <a href="{{ route('admin.empresas.show', $empresa->id) }}" class="fw-semibold text-decoration-none text-dark">{{ $empresa->nombre }}</a>
                                        <div class="small text-muted">{{ $empresa->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $empresa->cif }}</td>
                            <td>{{ $empresa->sector }}</td>
                            <td>{{ $empresa->trabajadores }}</td>
                            <td>@include('componentes.badge', ['status' => $empresa->estado])</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.empresas.show', $empresa->id) }}" class="btn btn-light btn-icon border" title="Ver"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.empresas.edit', $empresa->id) }}" class="btn btn-light btn-icon border" title="Editar"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.empresas.destroy', $empresa->id) }}" class="d-inline"
                                    onsubmit="return confirm('¿Eliminar esta empresa? Esta acción no se puede deshacer.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-light btn-icon border text-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state"><i class="bi bi-building"></i><p class="mb-0 mt-2">No hay empresas registradas.</p></div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Filtro de tabla sencillo (cliente) --}}
    @include('admin._table_filter')

@endsection

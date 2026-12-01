@extends('layouts.admin')

@section('title', 'Trabajadores')

@section('content')

    <div class="page-header">
        <div>
            <h1>Trabajadores</h1>
            <p>Administra la plantilla, sus datos y horarios.</p>
        </div>
        <a href="{{ route('admin.trabajadores.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nuevo trabajador
        </a>
    </div>

    <div class="wt-card">

        <div class="wt-card-header">
            <h2>Listado ({{ count($trabajadores) }})</h2>
            <div class="input-icon" style="min-width: 260px;">
                <i class="bi bi-search"></i>
                <input type="search" class="form-control form-control-sm" placeholder="Buscar trabajador..." data-table-filter="#tablaTrabajadores" aria-label="Buscar trabajador">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table wt-table" id="tablaTrabajadores">
                <thead>
                    <tr>
                        <th>Trabajador</th>
                        <th>DNI</th>
                        <th>Cargo</th>
                        <th>Empresa</th>
                        <th>Horario</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($trabajadores as $trabajador)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar">{{ mb_substr($trabajador->nombre, 0, 1) }}</span>
                                    <div>
                                        <a href="{{ route('admin.trabajadores.show', $trabajador->id) }}" class="fw-semibold text-decoration-none text-dark">{{ $trabajador->nombre }}</a>
                                        <div class="small text-muted">{{ $trabajador->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $trabajador->dni }}</td>
                            <td>{{ $trabajador->cargo }}</td>
                            <td>{{ $trabajador->empresa }}</td>
                            <td>{{ $trabajador->horario }}</td>
                            <td>@include('componentes.badge', ['status' => $trabajador->estado])</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.trabajadores.show', $trabajador->id) }}" class="btn btn-light btn-icon border" title="Ver"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.trabajadores.edit', $trabajador->id) }}" class="btn btn-light btn-icon border" title="Editar"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.trabajadores.destroy', $trabajador->id) }}" class="d-inline"
                                    onsubmit="return confirm('¿Eliminar este trabajador? Esta acción no se puede deshacer.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-light btn-icon border text-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state"><i class="bi bi-people"></i><p class="mb-0 mt-2">No hay trabajadores registrados.</p></div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('admin._table_filter')

@endsection

@extends('layouts.admin')

@section('title', 'Usuarios')

@section('content')

    <div class="page-header">
        <div>
            <h1>Usuarios</h1>
            <p>Cuentas con acceso a la plataforma.</p>
        </div>
        <a href="{{ route('admin.usuarios.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nuevo usuario
        </a>
    </div>

    <div class="wt-card">

        <div class="wt-card-header">
            <h2>Listado ({{ count($usuarios) }})</h2>
            <div class="input-icon" style="min-width: 260px;">
                <i class="bi bi-search"></i>
                <input type="search" class="form-control form-control-sm" placeholder="Buscar usuario..." data-table-filter="#tablaUsuarios" aria-label="Buscar usuario">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table wt-table" id="tablaUsuarios">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Rol</th>
                        <th>Empresa</th>
                        <th>Último acceso</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($usuarios as $usuario)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar">{{ mb_substr($usuario->name, 0, 1) }}</span>
                                    <div>
                                        <a href="{{ route('admin.usuarios.show', $usuario->id) }}" class="fw-semibold text-decoration-none text-dark">{{ $usuario->name }}</a>
                                        <div class="small text-muted">{{ $usuario->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>@include('componentes.badge', ['status' => $usuario->rol])</td>
                            <td>{{ $usuario->empresa }}</td>
                            <td>{{ $usuario->ultimo_acceso }}</td>
                            <td>@include('componentes.badge', ['status' => $usuario->estado])</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.usuarios.show', $usuario->id) }}" class="btn btn-light btn-icon border" title="Ver"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.usuarios.edit', $usuario->id) }}" class="btn btn-light btn-icon border" title="Editar"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.usuarios.destroy', $usuario->id) }}" class="d-inline"
                                    onsubmit="return confirm('¿Eliminar este usuario? Esta acción no se puede deshacer.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-light btn-icon border text-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state"><i class="bi bi-person-gear"></i><p class="mb-0 mt-2">No hay usuarios registrados.</p></div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('admin._table_filter')

@endsection

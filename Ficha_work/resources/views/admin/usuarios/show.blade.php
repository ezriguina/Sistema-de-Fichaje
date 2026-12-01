@extends('layouts.admin')

@section('title', $usuario->name)

@section('content')

    <div class="page-header">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.usuarios.index') }}">Usuarios</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detalle</li>
                </ol>
            </nav>
            <h1>{{ $usuario->name }}</h1>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.usuarios.edit', $usuario->id) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Editar</a>
            <a href="{{ route('admin.usuarios.index') }}" class="btn btn-light border">Volver</a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="wt-card text-center">
                <div class="wt-card-body">
                    <span class="avatar avatar-lg mb-3">{{ mb_substr($usuario->name, 0, 1) }}</span>
                    <h2 class="h5 fw-bold mb-1">{{ $usuario->name }}</h2>
                    <p class="text-muted mb-3">{{ $usuario->email }}</p>
                    @include('componentes.badge', ['status' => $usuario->rol])
                    @include('componentes.badge', ['status' => $usuario->estado])
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="wt-card">
                <div class="wt-card-header"><h2>Información de la cuenta</h2></div>
                <div class="wt-card-body">
                    <dl class="detail-list row mb-0">
                        <div class="col-sm-6"><dt>Empresa</dt><dd>{{ $usuario->empresa }}</dd></div>
                        <div class="col-sm-6"><dt>Rol</dt><dd>{{ $usuario->rol }}</dd></div>
                        <div class="col-sm-6"><dt>Estado</dt><dd>{{ $usuario->estado }}</dd></div>
                        <div class="col-sm-6"><dt>Último acceso</dt><dd>{{ $usuario->ultimo_acceso }}</dd></div>
                    </dl>
                </div>
            </div>
        </div>
    </div>

@endsection

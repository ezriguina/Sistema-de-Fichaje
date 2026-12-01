@extends('layouts.admin')

@section('title', 'Editar usuario')

@section('content')

    <div class="page-header">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.usuarios.index') }}">Usuarios</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Editar</li>
                </ol>
            </nav>
            <h1>Editar {{ $usuario->name }}</h1>
        </div>
    </div>

    <div class="wt-card">
        <div class="wt-card-body">
            <form method="POST" action="{{ route('admin.usuarios.update', $usuario->id) }}">
                @csrf
                @method('PUT')
                @include('admin.usuarios._form')
            </form>
        </div>
    </div>

@endsection

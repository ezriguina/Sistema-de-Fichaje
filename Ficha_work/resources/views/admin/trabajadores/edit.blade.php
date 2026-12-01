@extends('layouts.admin')

@section('title', 'Editar trabajador')

@section('content')

    <div class="page-header">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.trabajadores.index') }}">Trabajadores</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Editar</li>
                </ol>
            </nav>
            <h1>Editar {{ $trabajador->nombre }}</h1>
        </div>
    </div>

    <div class="wt-card">
        <div class="wt-card-body">
            <form method="POST" action="{{ route('admin.trabajadores.update', $trabajador->id) }}">
                @csrf
                @method('PUT')
                @include('admin.trabajadores._form')
            </form>
        </div>
    </div>

@endsection

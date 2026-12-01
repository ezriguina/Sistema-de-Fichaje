@extends('layouts.admin')

@section('title', 'Nuevo usuario')

@section('content')

    <div class="page-header">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.usuarios.index') }}">Usuarios</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Nuevo</li>
                </ol>
            </nav>
            <h1>Nuevo usuario</h1>
        </div>
    </div>

    <div class="wt-card">
        <div class="wt-card-body">
            <form method="POST" action="{{ route('admin.usuarios.store') }}">
                @csrf
                @include('admin.usuarios._form')
            </form>
        </div>
    </div>

@endsection

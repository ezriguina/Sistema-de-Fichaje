@extends('layouts.admin')

@section('title', 'Nuevo trabajador')

@section('content')

    <div class="page-header">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.trabajadores.index') }}">Trabajadores</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Nuevo</li>
                </ol>
            </nav>
            <h1>Nuevo trabajador</h1>
        </div>
    </div>

    <div class="wt-card">
        <div class="wt-card-body">
            <form method="POST" action="{{ route('admin.trabajadores.store') }}">
                @csrf
                @include('admin.trabajadores._form')
            </form>
        </div>
    </div>

@endsection

@extends('layouts.admin')

@section('title', 'Editar horario')

@section('content')

    <div class="page-header">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.horarios.index') }}">Horarios</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Editar</li>
                </ol>
            </nav>
            <h1>Editar {{ $horario->nombre }}</h1>
        </div>
    </div>

    <div class="wt-card">
        <div class="wt-card-body">
            <form method="POST" action="{{ route('admin.horarios.update', $horario->id) }}">
                @csrf
                @method('PUT')
                @include('admin.horarios._form')
            </form>
        </div>
    </div>

@endsection

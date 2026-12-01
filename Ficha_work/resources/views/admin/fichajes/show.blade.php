@extends('layouts.admin')

@section('title', 'Detalle de fichaje')

@section('content')

    <div class="page-header">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.fichajes.index') }}">Fichajes</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detalle</li>
                </ol>
            </nav>
            <h1>Fichaje de {{ $fichaje->trabajador }}</h1>
            <p>{{ $fichaje->fecha }} · {{ $fichaje->empresa }}</p>
        </div>
        <a href="{{ route('admin.fichajes.index') }}" class="btn btn-light border">Volver</a>
    </div>

    <div class="row g-3">

        <div class="col-lg-5">
            <div class="wt-card">
                <div class="wt-card-header"><h2>Resumen</h2> @include('componentes.badge', ['status' => $fichaje->estado])</div>
                <div class="wt-card-body">
                    <dl class="detail-list row mb-0">
                        <div class="col-6"><dt>Entrada</dt><dd>{{ $fichaje->entrada }}</dd></div>
                        <div class="col-6"><dt>Salida</dt><dd>{{ $fichaje->salida }}</dd></div>
                        <div class="col-6"><dt>Tiempo de pausa</dt><dd class="mb-0">{{ $fichaje->pausa }}</dd></div>
                        <div class="col-6"><dt>Total trabajado</dt><dd class="mb-0 fw-bold">{{ $fichaje->total }}</dd></div>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="wt-card">
                <div class="wt-card-header"><h2>Cronología del día</h2></div>
                <div class="wt-card-body">
                    <ul class="timeline">
                        @foreach ($eventos as $evento)
                            <li class="{{ $evento->tipo === 'in' ? '' : $evento->tipo }}">
                                <div class="fw-semibold">{{ $evento->texto }}</div>
                                <small class="text-muted">{{ $evento->hora }}</small>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

    </div>

@endsection

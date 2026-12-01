@extends('layouts.trabajador')

@section('title', 'Nueva incidencia')

@section('content')

    <div class="page-header">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('trabajador.incidencias.index') }}">Incidencias</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Nueva</li>
                </ol>
            </nav>
            <h1>Nueva incidencia</h1>
            <p>Cuéntanos qué ocurrió para que podamos corregir tu fichaje.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8">
            <div class="wt-card">
                <div class="wt-card-body">
                    <form method="POST" action="{{ route('trabajador.incidencias.store') }}">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="tipo" class="form-label">Tipo de incidencia *</label>
                                <select id="tipo" name="tipo" class="form-select @error('tipo') is-invalid @enderror" required>
                                    <option value="">Selecciona un tipo</option>
                                    @foreach (['Olvido de entrada', 'Olvido de salida', 'Error de fichaje', 'Cambio de horario', 'Otro'] as $tipo)
                                        <option value="{{ $tipo }}" @selected(old('tipo') === $tipo)>{{ $tipo }}</option>
                                    @endforeach
                                </select>
                                @error('tipo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="fecha" class="form-label">Fecha afectada *</label>
                                <input type="date" id="fecha" name="fecha" value="{{ old('fecha') }}"
                                    class="form-control @error('fecha') is-invalid @enderror" required>
                                @error('fecha') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="hora_entrada" class="form-label">Hora de entrada correcta</label>
                                <input type="time" id="hora_entrada" name="hora_entrada" value="{{ old('hora_entrada') }}" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label for="hora_salida" class="form-label">Hora de salida correcta</label>
                                <input type="time" id="hora_salida" name="hora_salida" value="{{ old('hora_salida') }}" class="form-control">
                            </div>

                            <div class="col-12">
                                <label for="descripcion" class="form-label">Descripción *</label>
                                <textarea id="descripcion" name="descripcion" rows="4" maxlength="500"
                                    class="form-control @error('descripcion') is-invalid @enderror"
                                    placeholder="Explica brevemente qué ocurrió..." required>{{ old('descripcion') }}</textarea>
                                @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="{{ route('trabajador.incidencias.index') }}" class="btn btn-light border">Cancelar</a>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Enviar incidencia</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

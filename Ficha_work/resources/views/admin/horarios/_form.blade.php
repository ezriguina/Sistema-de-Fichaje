{{--
    Formulario compartido de horarios (create / edit).
    Variables: $horario (opcional, solo en edicion)
--}}

@php
    $h = $horario ?? null;
    $diasSemana = ['Lun' => 'Lunes', 'Mar' => 'Martes', 'Mie' => 'Miércoles', 'Jue' => 'Jueves', 'Vie' => 'Viernes', 'Sab' => 'Sábado', 'Dom' => 'Domingo'];
    // Por defecto Lun-Vie. Con backend: usa los dias guardados del horario.
    $diasActivos = old('dias', ['Lun', 'Mar', 'Mie', 'Jue', 'Vie']);
@endphp

<div class="row g-3">
    <div class="col-12">
        <label for="nombre" class="form-label">Nombre del horario *</label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $h->nombre ?? '') }}"
            class="form-control @error('nombre') is-invalid @enderror" placeholder="Ej: Jornada completa" required>
        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="hora_entrada" class="form-label">Hora de entrada *</label>
        <input type="time" id="hora_entrada" name="hora_entrada" value="{{ old('hora_entrada', $h->hora_entrada ?? '09:00') }}"
            class="form-control @error('hora_entrada') is-invalid @enderror" required>
        @error('hora_entrada') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="hora_salida" class="form-label">Hora de salida *</label>
        <input type="time" id="hora_salida" name="hora_salida" value="{{ old('hora_salida', $h->hora_salida ?? '17:00') }}"
            class="form-control @error('hora_salida') is-invalid @enderror" required>
        @error('hora_salida') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="descanso" class="form-label">Descanso (minutos)</label>
        <input type="number" min="0" step="5" id="descanso" name="descanso" value="{{ old('descanso', $h->descanso ?? 30) }}"
            class="form-control @error('descanso') is-invalid @enderror">
        @error('descanso') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <span class="form-label d-block">Días laborables</span>
        <div class="d-flex flex-wrap gap-2">
            @foreach ($diasSemana as $codigo => $nombreDia)
                <div>
                    <input type="checkbox" class="btn-check" id="dia_{{ $codigo }}" name="dias[]" value="{{ $codigo }}"
                        @checked(in_array($codigo, $diasActivos))>
                    <label class="btn btn-outline-primary btn-sm" for="dia_{{ $codigo }}">{{ $nombreDia }}</label>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
    <a href="{{ route('admin.horarios.index') }}" class="btn btn-light border">Cancelar</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Guardar horario</button>
</div>

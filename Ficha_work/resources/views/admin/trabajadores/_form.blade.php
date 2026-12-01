{{--
    Formulario compartido de trabajadores (create / edit).
    Variables: $empresas, $horarios, $trabajador (opcional, solo en edicion)
--}}

@php $t = $trabajador ?? null; @endphp

<h3 class="h6 fw-bold text-muted text-uppercase mb-3">Datos personales</h3>
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label for="nombre" class="form-label">Nombre completo *</label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $t->nombre ?? '') }}"
            class="form-control @error('nombre') is-invalid @enderror" required>
        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Correo electrónico *</label>
        <input type="email" id="email" name="email" value="{{ old('email', $t->email ?? '') }}"
            class="form-control @error('email') is-invalid @enderror" required>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="dni" class="form-label">DNI / NIE *</label>
        <input type="text" id="dni" name="dni" value="{{ old('dni', $t->dni ?? '') }}"
            class="form-control @error('dni') is-invalid @enderror" required>
        @error('dni') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="telefono" class="form-label">Teléfono</label>
        <input type="tel" id="telefono" name="telefono" value="{{ old('telefono', $t->telefono ?? '') }}"
            class="form-control @error('telefono') is-invalid @enderror">
        @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<h3 class="h6 fw-bold text-muted text-uppercase mb-3">Datos laborales</h3>
<div class="row g-3">
    <div class="col-md-6">
        <label for="empresa" class="form-label">Empresa *</label>
        <select id="empresa" name="empresa" class="form-select @error('empresa') is-invalid @enderror" required>
            <option value="">Selecciona una empresa</option>
            @foreach ($empresas as $empresa)
                <option value="{{ $empresa->id }}" @selected(old('empresa', $t->empresa ?? '') === $empresa->nombre)>{{ $empresa->nombre }}</option>
            @endforeach
        </select>
        @error('empresa') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="cargo" class="form-label">Cargo</label>
        <input type="text" id="cargo" name="cargo" value="{{ old('cargo', $t->cargo ?? '') }}" class="form-control">
    </div>

    <div class="col-md-4">
        <label for="horario" class="form-label">Horario</label>
        <select id="horario" name="horario" class="form-select">
            <option value="">Sin horario</option>
            @foreach ($horarios as $horario)
                <option value="{{ $horario->id }}" @selected(old('horario', $t->horario ?? '') === $horario->nombre)>
                    {{ $horario->nombre }} ({{ $horario->hora_entrada }} - {{ $horario->hora_salida }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label for="fecha_alta" class="form-label">Fecha de alta</label>
        <input type="date" id="fecha_alta" name="fecha_alta" value="{{ old('fecha_alta') }}" class="form-control">
    </div>

    <div class="col-md-4">
        <label for="estado" class="form-label">Estado</label>
        <select id="estado" name="estado" class="form-select">
            @foreach (['Activo', 'Inactivo'] as $opcion)
                <option value="{{ $opcion }}" @selected(old('estado', $t->estado ?? 'Activo') === $opcion)>{{ $opcion }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
    <a href="{{ route('admin.trabajadores.index') }}" class="btn btn-light border">Cancelar</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Guardar trabajador</button>
</div>

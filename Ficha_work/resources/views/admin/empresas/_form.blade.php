{{--
    Formulario compartido de empresas (create / edit).
    Variables: $empresa (opcional, solo en edicion)
--}}

@php $e = $empresa ?? null; @endphp

<div class="row g-3">
    <div class="col-md-8">
        <label for="nombre" class="form-label">Nombre de la empresa *</label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $e->nombre ?? '') }}"
            class="form-control @error('nombre') is-invalid @enderror" required>
        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="cif" class="form-label">CIF *</label>
        <input type="text" id="cif" name="cif" value="{{ old('cif', $e->cif ?? '') }}"
            class="form-control @error('cif') is-invalid @enderror" required>
        @error('cif') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Correo de contacto *</label>
        <input type="email" id="email" name="email" value="{{ old('email', $e->email ?? '') }}"
            class="form-control @error('email') is-invalid @enderror" required>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="telefono" class="form-label">Teléfono</label>
        <input type="tel" id="telefono" name="telefono" value="{{ old('telefono', $e->telefono ?? '') }}"
            class="form-control @error('telefono') is-invalid @enderror">
        @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-8">
        <label for="direccion" class="form-label">Dirección</label>
        <input type="text" id="direccion" name="direccion" value="{{ old('direccion', $e->direccion ?? '') }}"
            class="form-control @error('direccion') is-invalid @enderror">
        @error('direccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="sector" class="form-label">Sector</label>
        <input type="text" id="sector" name="sector" value="{{ old('sector', $e->sector ?? '') }}"
            class="form-control @error('sector') is-invalid @enderror">
        @error('sector') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="estado" class="form-label">Estado</label>
        <select id="estado" name="estado" class="form-select">
            @foreach (['Activa', 'Inactiva'] as $opcion)
                <option value="{{ $opcion }}" @selected(old('estado', $e->estado ?? 'Activa') === $opcion)>{{ $opcion }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
    <a href="{{ route('admin.empresas.index') }}" class="btn btn-light border">Cancelar</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Guardar empresa</button>
</div>

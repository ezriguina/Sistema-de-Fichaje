{{--
    Formulario compartido de usuarios (create / edit).
    Variables: $empresas, $usuario (opcional, solo en edicion)
--}}

@php $u = $usuario ?? null; @endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Nombre completo *</label>
        <input type="text" id="name" name="name" value="{{ old('name', $u->name ?? '') }}"
            class="form-control @error('name') is-invalid @enderror" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Correo electrónico *</label>
        <input type="email" id="email" name="email" value="{{ old('email', $u->email ?? '') }}"
            class="form-control @error('email') is-invalid @enderror" required>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="rol" class="form-label">Rol *</label>
        <select id="rol" name="rol" class="form-select @error('rol') is-invalid @enderror" required>
            @foreach (['Administrador', 'Trabajador'] as $rol)
                <option value="{{ $rol }}" @selected(old('rol', $u->rol ?? 'Trabajador') === $rol)>{{ $rol }}</option>
            @endforeach
        </select>
        @error('rol') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="empresa" class="form-label">Empresa</label>
        <select id="empresa" name="empresa" class="form-select">
            <option value="">Sin empresa</option>
            @foreach ($empresas as $empresa)
                <option value="{{ $empresa->id }}" @selected(old('empresa', $u->empresa ?? '') === $empresa->nombre)>{{ $empresa->nombre }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label for="estado" class="form-label">Estado</label>
        <select id="estado" name="estado" class="form-select">
            @foreach (['Activo', 'Inactivo'] as $opcion)
                <option value="{{ $opcion }}" @selected(old('estado', $u->estado ?? 'Activo') === $opcion)>{{ $opcion }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label for="password" class="form-label">Contraseña {{ $u ? '(déjala vacía para no cambiarla)' : '*' }}</label>
        <input type="password" id="password" name="password" autocomplete="new-password"
            class="form-control @error('password') is-invalid @enderror" {{ $u ? '' : 'required' }}>
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="password_confirmation" class="form-label">Repite la contraseña</label>
        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" class="form-control">
    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-light border">Cancelar</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Guardar usuario</button>
</div>

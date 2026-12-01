@extends('layouts.trabajador')

@section('title', 'Mi perfil')

@section('content')

    <div class="page-header">
        <div>
            <h1>Mi perfil</h1>
            <p>Gestiona tus datos de contacto y tu contraseña.</p>
        </div>
    </div>

    <div class="row g-3">

        <div class="col-lg-4">
            <div class="wt-card text-center">
                <div class="wt-card-body">
                    <span class="avatar avatar-lg mb-3">{{ mb_substr($perfil->nombre, 0, 1) }}</span>
                    <h2 class="h5 fw-bold mb-1">{{ $perfil->nombre }}</h2>
                    <p class="text-muted mb-3">{{ $perfil->cargo }}</p>
                    <hr>
                    <dl class="detail-list text-start mb-0">
                        <dt>Empresa</dt><dd>{{ $perfil->empresa }}</dd>
                        <dt>Horario</dt><dd>{{ $perfil->horario }}</dd>
                        <dt>Fecha de alta</dt><dd class="mb-0">{{ $perfil->fecha_alta }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-8">

            <div class="wt-card mb-3">
                <div class="wt-card-header"><h2>Datos personales</h2></div>
                <div class="wt-card-body">
                    <form method="POST" action="{{ route('trabajador.perfil.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nombre" class="form-label">Nombre completo</label>
                                <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $perfil->nombre) }}"
                                    class="form-control @error('nombre') is-invalid @enderror" required>
                                @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Correo electrónico</label>
                                <input type="email" id="email" name="email" value="{{ old('email', $perfil->email) }}"
                                    class="form-control @error('email') is-invalid @enderror" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="tel" id="telefono" name="telefono" value="{{ old('telefono', $perfil->telefono) }}" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label for="dni" class="form-label">DNI / NIE</label>
                                <input type="text" id="dni" value="{{ $perfil->dni }}" class="form-control" disabled>
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Guardar cambios</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="wt-card">
                <div class="wt-card-header"><h2>Cambiar contraseña</h2></div>
                <div class="wt-card-body">
                    <form method="POST" action="{{ route('trabajador.perfil.password') }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-12">
                                <label for="current_password" class="form-label">Contraseña actual</label>
                                <input type="password" id="current_password" name="current_password" autocomplete="current-password"
                                    class="form-control @error('current_password') is-invalid @enderror" required>
                                @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label">Nueva contraseña</label>
                                <input type="password" id="password" name="password" autocomplete="new-password"
                                    class="form-control @error('password') is-invalid @enderror" required>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label">Repite la nueva contraseña</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" class="form-control" required>
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-outline-primary"><i class="bi bi-key"></i> Actualizar contraseña</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

@endsection

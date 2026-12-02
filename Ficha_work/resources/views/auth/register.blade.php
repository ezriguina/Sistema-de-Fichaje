@extends('layouts.auth')

@section('title', 'Crear cuenta')

@section('content')

    <h1 class="fw-bold mb-1">Crea tu cuenta</h1>
    <p class="text-muted mb-4">Empieza a gestionar las jornadas de tu empresa en minutos.</p>

    <form method="POST" action="{{ route('register.store') }}" enctype="multipart/form-data" novalidate>
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Nombre completo</label>
            <div class="input-icon">
                <i class="bi bi-person"></i>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                    class="form-control @error('name') is-invalid @enderror"
                    placeholder="Nombre y apellidos" autocomplete="name" required autofocus>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <div class="input-icon">
                <i class="bi bi-envelope"></i>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="tu@empresa.com" autocomplete="email" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Foto del empleado: arrastrar y soltar (quita 'required' => true si quieres que sea opcional) --}}
        @include('componentes.dropzone', [
            'name' => 'foto_perfil',
            'label' => 'Foto de empleado',
            'required' => true,
            'maxMb' => 2,
        ])

        <div class="row g-3 mb-3">
            <div class="col-sm-6">
                <label for="password" class="form-label">Contraseña</label>
                <div class="input-icon">
                    <i class="bi bi-lock"></i>
                    <input type="password" id="password" name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Mín. 8 caracteres" autocomplete="new-password" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="col-sm-6">
                <label for="password_confirmation" class="form-label">Repite la contraseña</label>
                <div class="input-icon">
                    <i class="bi bi-lock-fill"></i>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        class="form-control" placeholder="Repítela" autocomplete="new-password" required>
                </div>
            </div>
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" name="terms" id="terms" value="1" required>
            <label class="form-check-label small" for="terms">
                Acepto los términos de uso y la política de privacidad
            </label>
            @error('terms')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2">
            Crear cuenta <i class="bi bi-arrow-right"></i>
        </button>
    </form>

    <p class="text-center text-muted mt-4 mb-0">
        ¿Ya tienes cuenta?
        <a href="{{ route('login') }}" class="fw-semibold text-decoration-none text-primary">Iniciar sesión</a>
    </p>

    <p class="text-center mt-3 mb-0">
        <a href="{{ url('/') }}" class="small text-muted text-decoration-none">
            <i class="bi bi-arrow-left"></i> Volver al inicio
        </a>
    </p>

@endsection

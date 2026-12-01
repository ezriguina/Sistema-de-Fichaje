@extends('layouts.auth')

@section('title', 'Iniciar sesión')

@section('content')

    <h1 class="fw-bold mb-1">Bienvenido de nuevo</h1>
    <p class="text-muted mb-4">Accede con tu cuenta para fichar y consultar tu jornada.</p>

    <form method="POST" action="{{ route('login.store') }}" novalidate>
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <div class="input-icon">
                <i class="bi bi-envelope"></i>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="tu@empresa.com" autocomplete="email" required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <div class="input-icon">
                <i class="bi bi-lock"></i>
                <input type="password" id="password" name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Tu contraseña" autocomplete="current-password" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small" for="remember">Recordarme</label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2">
            Iniciar sesión <i class="bi bi-arrow-right"></i>
        </button>
    </form>

    <p class="text-center text-muted mt-4 mb-0">
        ¿Aún no tienes cuenta?
        <a href="{{ route('register') }}" class="fw-semibold text-decoration-none text-primary">Crear cuenta</a>
    </p>

    <p class="text-center mt-3 mb-0">
        <a href="{{ url('/') }}" class="small text-muted text-decoration-none">
            <i class="bi bi-arrow-left"></i> Volver al inicio
        </a>
    </p>

@endsection

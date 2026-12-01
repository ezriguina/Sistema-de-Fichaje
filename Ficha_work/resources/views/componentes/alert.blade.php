{{--
    Alertas reutilizables.

    Uso automatico (ya incluido en los layouts):
        return back()->with('success', 'Guardado correctamente');
        return back()->with('error', 'Algo salio mal');
        (tambien: 'warning' e 'info')
        Los errores de validacion ($errors) se muestran solos.

    Uso manual:
        @include('componentes.alert', ['type' => 'info', 'message' => 'Texto del aviso'])
--}}

@php
    $alertTypes = [
        'success' => ['icon' => 'bi-check-circle-fill', 'class' => 'success'],
        'error'   => ['icon' => 'bi-x-circle-fill', 'class' => 'danger'],
        'warning' => ['icon' => 'bi-exclamation-triangle-fill', 'class' => 'warning'],
        'info'    => ['icon' => 'bi-info-circle-fill', 'class' => 'info'],
    ];
@endphp

{{-- Alerta manual --}}
@isset($message)
    @php $current = $alertTypes[$type ?? 'info'] ?? $alertTypes['info']; @endphp
    <div class="alert alert-{{ $current['class'] }} alert-dismissible fade show d-flex align-items-center gap-2 border-0 shadow-sm" role="alert">
        <i class="bi {{ $current['icon'] }}"></i>
        <div>{{ $message }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
@endisset

{{-- Mensajes flash de sesion --}}
@foreach ($alertTypes as $key => $config)
    @if (session($key))
        <div class="alert alert-{{ $config['class'] }} alert-dismissible fade show d-flex align-items-center gap-2 border-0 shadow-sm" role="alert">
            <i class="bi {{ $config['icon'] }}"></i>
            <div>{{ session($key) }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif
@endforeach

{{-- Errores de validacion --}}
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
        <div class="d-flex align-items-center gap-2 fw-semibold mb-1">
            <i class="bi bi-x-circle-fill"></i> Revisa los siguientes campos:
        </div>
        <ul class="mb-0 ps-4">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
@endif

{{--
    Badge de estado con color automatico segun el texto.
    Uso: @include('componentes.badge', ['status' => $fichaje->estado])
--}}

@php
    $badgeClass = match (mb_strtolower((string) ($status ?? ''))) {
        'activo', 'activa', 'completo', 'aprobada' => 'success',
        'en curso', 'pendiente'                   => 'warning',
        'inactivo', 'inactiva', 'incidencia', 'rechazada' => 'danger',
        'administrador'                            => 'primary',
        'trabajador'                               => 'info',
        default                                    => 'secondary',
    };
@endphp

<span class="badge-soft {{ $badgeClass }}">{{ $status ?? '—' }}</span>

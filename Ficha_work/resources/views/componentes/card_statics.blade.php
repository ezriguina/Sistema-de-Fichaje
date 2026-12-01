{{--
    Tarjeta de estadistica.

    Uso:
        @include('componentes.card_statics', [
            'title'  => 'Trabajadores',   // etiqueta
            'value'  => 42,               // numero o texto grande
            'icon'   => 'bi-people',      // icono de Bootstrap Icons
            'color'  => 'purple',         // purple | green | orange | red | blue
            'detail' => '+3 este mes',    // (opcional) texto pequeno inferior
        ])
--}}

<div class="wt-card stat-card h-100">
    <div class="stat-icon {{ $color ?? 'purple' }}">
        <i class="bi {{ $icon ?? 'bi-graph-up' }}"></i>
    </div>

    <div>
        <div class="stat-value">{{ $value ?? 0 }}</div>
        <div class="stat-label">{{ $title ?? '' }}</div>

        @isset($detail)
            <div class="small text-muted mt-1">{{ $detail }}</div>
        @endisset
    </div>
</div>

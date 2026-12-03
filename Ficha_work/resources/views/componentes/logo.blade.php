{{--
    LOGO de la web (símbolo + nombre). Es el ÚNICO sitio donde se define: cámbialo aquí y se actualiza en toda la web.

    Archivos (en public/img/):
        logo-mark.png        símbolo naranja, fondo transparente  -> fondos claros
        logo-mark-white.png  símbolo blanco, fondo transparente   -> fondos naranjas u oscuros

    Uso:
        @include('componentes.logo')                                          // fondo claro, 32 px
        @include('componentes.logo', ['variant' => 'light', 'height' => 40])  // fondo naranja / oscuro
--}}

@php
    $logoVariant = $variant ?? 'default'; // default | light
    $logoHeight = $height ?? 32;
    $logoWidth = (int) round($logoHeight * 0.542); // proporción del símbolo (ancho / alto)
    $logoFile = $logoVariant === 'light' ? 'img/logo-mark-white.png' : 'img/logo-mark.png';
@endphp

<span class="brand-logo brand-logo--{{ $logoVariant }}" style="font-size: {{ round($logoHeight * 0.72) }}px">
    <img src="{{ asset($logoFile) }}" alt="" width="{{ $logoWidth }}" height="{{ $logoHeight }}" decoding="async">
    <span class="brand-logo-text">TRACKIFY</span>
</span>

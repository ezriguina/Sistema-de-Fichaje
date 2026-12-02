{{--
    <head> compartido por los layouts auth, admin y trabajador.
    Variables:
      $robots      -> directiva para buscadores (por defecto noindex, nofollow)
      $titleSuffix -> sufijo del <title>
    Cada vista define @section('title') y, opcionalmente, @section('description').
--}}
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>@yield('title', 'Panel') | {{ $titleSuffix ?? 'WorkTrack' }}</title>
<meta name="description" content="@yield('description', 'WorkTrack: plataforma de control horario y registro de jornada para empresas y trabajadores.')">

{{-- Las zonas privadas no deben indexarse --}}
<meta name="robots" content="{{ $robots ?? 'noindex, nofollow' }}">
<meta name="theme-color" content="#ff5a14">
<meta name="application-name" content="WorkTrack">
<link rel="canonical" href="{{ url()->current() }}">

<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
<link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">

<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="{{ asset('css/worktrack.css') }}" rel="stylesheet">
@stack('styles')

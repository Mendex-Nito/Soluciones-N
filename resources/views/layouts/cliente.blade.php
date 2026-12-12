<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('titulo', 'Soluciones N') | Soluciones N</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700&family=Barlow:wght@400;600&display=swap">
<link rel="stylesheet" href="{{ asset('recursos/admin.css') }}">
<link rel="stylesheet" href="{{ asset('recursos/cuenta.css') }}">
<link rel="stylesheet" href="{{ asset('recursos/cotizar.css') }}">
<script src="{{ asset('recursos/js/cuenta.js') }}" defer></script>
@stack('scripts')
</head>
<body>
<header class="adm-barra">
  <a class="adm-logo" href="{{ route('inicio') }}"><span class="logo-caja">LOGO</span>SOLUCIONES N</a>
  <div class="adm-usuario">
    <a href="{{ route('inicio') }}">Inicio</a>
    <a href="{{ route('cotizacion.crear') }}">Cotizar</a>
    <a href="{{ route('cotizacion.index') }}">Mis cotizaciones</a>
    @include('partials.menu-cuenta')
  </div>
</header>

<div class="cliente-cuerpo">
  <main class="adm-contenido">
    @if (session('exito'))
      <div class="alerta alerta-ok" role="status">{{ session('exito') }}</div>
    @endif
    @if (session('error'))
      <div class="alerta alerta-error" role="alert">{{ session('error') }}</div>
    @endif

    @yield('contenido')
  </main>
</div>
</body>
</html>

<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('titulo', 'Panel') | Soluciones N</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700&family=Barlow:wght@400;600&display=swap">
<link rel="stylesheet" href="{{ asset('recursos/admin.css') }}">
<link rel="stylesheet" href="{{ asset('recursos/cuenta.css') }}">
<script src="{{ asset('recursos/js/cuenta.js') }}" defer></script>
</head>
<body>
<header class="adm-barra">
  <a class="adm-logo" href="{{ route('admin.panel') }}"><span class="logo-caja">LOGO</span>SOLUCIONES N</a>
  <div class="adm-usuario">
    <a href="{{ route('inicio') }}">Ver sitio</a>
    @include('partials.menu-cuenta')
  </div>
</header>

<div class="adm-cuerpo">
  <aside class="adm-menu" aria-label="Administración">
    <a href="{{ route('admin.servicios.index') }}" @class(['activo' => request()->routeIs('admin.servicios.*')])>Servicios</a>
    <a href="{{ route('admin.cotizaciones.index') }}" @class(['activo' => request()->routeIs('admin.cotizaciones.*')])>Cotizaciones</a>
    <a href="{{ route('admin.reportes.index') }}" @class(['activo' => request()->routeIs('admin.reportes.*')])>Reportes</a>
  </aside>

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

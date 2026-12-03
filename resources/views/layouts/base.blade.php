<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('titulo', 'Constructora')</title>
<meta name="description" content="@yield('descripcion', 'Constructora: construcción residencial, comercial, remodelaciones y diseño arquitectónico.')">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700&family=Barlow:wght@400;600&display=swap">
<link rel="stylesheet" href="{{ asset('recursos/estilos.css') }}">
@stack('estilos')
@stack('scripts_head')
</head>
<body @yield('atributos_body')>
@yield('contenido')
@stack('scripts_body')
</body>
</html>

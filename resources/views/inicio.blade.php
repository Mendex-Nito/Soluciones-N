@extends('layouts.base')

@section('titulo', '[Nombre constructora] | Construimos con solidez')
@section('atributos_body', 'id="arriba"')

@push('scripts_head')
<script src="{{ asset('recursos/js/datos.js') }}" defer></script>
<script src="{{ asset('recursos/js/escena.js') }}" defer></script>
<script src="{{ asset('recursos/js/carrusel.js') }}" defer></script>
<script src="{{ asset('recursos/js/animaciones.js') }}" defer></script>
<script src="{{ asset('recursos/js/principal.js') }}" defer></script>
<!-- desplegable de usuario -->
 <script src="{{ asset('recursos/js/cuenta.js') }}" defer></script>
@endpush

@push('estilos')
<link rel="stylesheet" href="{{ asset('recursos/cuenta.css') }}">
<link rel="stylesheet" href="{{ asset('recursos/servicios.css') }}">
@endpush
<!-- fin desplegable de usuario -->
 
@section('contenido')
<header class="barra">
  <a class="logotipo" href="#arriba"><span class="logo-caja">LOGO</span><span data-empresa></span></a>
  <nav aria-label="Principal">
    <a class="boton" href="{{ route('cotizacion.crear') }}">Solicita tu cotización</a>
    <a href="#proyectos">Proyectos realizados</a>
    <a href="#contacto">Contacto</a>
    <a href="#nosotros">Acerca de nosotros</a> 

    <!--  boton inicio de secion "ingresar" -->
      @auth
        @include('partials.menu-cuenta')
      @else
        <a class="ingresar" href="{{ route('acceso') }}">Ingresar</a>
      @endauth
    <!-- fin  boton inicio de secion "ingresar" -->
  </nav>
</header>

<main>
  <section id="nosotros" class="inicio">
    <div class="fondo" aria-hidden="true"><i class="forma-1"></i><i class="forma-2"></i><i class="forma-3"></i></div>
    <div class="contenedor portada">
      <div>
        <div class="franja crece"></div>
        <h1>
          <span class="palabra" style="--orden:0">Construimos</span>
          <span class="palabra" style="--orden:1">con</span>
          <span class="palabra resaltada" style="--orden:2">solidez</span>
          <span class="palabra" style="--orden:3">lo</span>
          <span class="palabra" style="--orden:4">que</span>
          <span class="palabra" style="--orden:5">imaginas</span>
        </h1>
        <p class="aparece" style="--demora:1.1s">Somos una constructora comprometida con levantar espacios seguros, bien acabados y a la medida de cada cliente. Acompañamos tu obra desde la idea hasta la entrega.</p>
        <div class="acciones aparece" style="--demora:1.3s">
          <a class="boton" href="{{ route('cotizacion.crear') }}">Solicita tu cotización</a>
          <a class="ver" href="#servicios">Ver servicios <span>↓</span></a>
        </div>
      </div>
      <div class="escena" id="escena" aria-hidden="true"></div>
    </div>
  </section>

  <div class="cinta" aria-hidden="true"><div class="pista" id="pista"></div></div>

  <section id="servicios" class="seccion alterna flujo" data-carrusel="servicios" data-url-cotizar="{{ route('cotizacion.crear') }}">
    <div class="contenedor"><div class="franja"></div><h2>Nuestros servicios</h2></div>
    <div class="zona"></div>
    {{-- Servicios activos creados por el administrador: los lee principal.js --}}
    <script id="datos-servicios" type="application/json">@json($servicios)</script>
  </section>

  <section id="proyectos" class="seccion anillo oscura" data-carrusel="proyectos">
    <div class="contenedor"><div class="franja"></div><h2>Proyectos realizados</h2></div>
    <div class="zona"></div>
  </section>
</main>

<footer id="contacto">
  <div class="contenedor columnas-pie">
    <div>
      <a class="logotipo" href="#arriba"><span class="logo-caja">LOGO</span><span data-empresa></span></a>
      <p>Construimos con solidez, calidad y compromiso.</p>
    </div>
    <div><h3>Dirección</h3><p data-contacto="direccion"></p></div>
    <div><h3>Correos</h3><p data-contacto="correos"></p></div>
    <div><h3>Teléfonos</h3><p data-contacto="telefonos"></p></div>
  </div>
  <div class="derechos">[ Espacio reservado para derechos de autor ]</div>
</footer>
@endsection

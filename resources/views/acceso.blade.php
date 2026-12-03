@extends('layouts.base')

@section('titulo', 'Acceso | [Nombre constructora]')
@section('atributos_body', 'class="acceso"')

@push('estilos')
<link rel="stylesheet" href="{{ asset('recursos/acceso.css') }}">
@endpush

@push('scripts_head')
<script src="{{ asset('recursos/js/acceso.js') }}" defer></script>
@endpush

@section('contenido')
<aside class="lado">
<div class="fondo" aria-hidden="true"><i class="forma-1"></i><i class="forma-2"></i><i class="forma-3"></i></div>
<div class="horizonte" aria-hidden="true"><i style="height:38%;--indice:0"></i><i style="height:62%;--indice:1"></i><i style="height:48%;--indice:2"></i><i style="height:85%;--indice:3"></i><i style="height:55%;--indice:4"></i><i style="height:72%;--indice:5"></i><i style="height:44%;--indice:6"></i></div>
<a class="logotipo" href="{{ route('inicio') }}"><span class="logo-caja">LOGO</span>[Nombre constructora]</a>
<div class="mensaje">
<div class="franja crece"></div>
<h1><span class="palabra" style="--orden:0">Construyamos</span> <span class="palabra" style="--orden:1">juntos</span> <span class="palabra" style="--orden:2">tu</span> <span class="palabra" style="--orden:3">próximo</span> <span class="palabra" style="--orden:4">proyecto</span></h1>
<p>Crea tu cuenta para pedir asesorías y cotizaciones de forma rápida.</p>
<ul>
<li>Solicita cotizaciones en minutos</li>
<li>Conoce nuestros proyectos realizados</li>
<li>Atención directa con nuestro equipo</li>
</ul>
</div>
<small>© [Año] [Nombre constructora]</small>
</aside>

<main class="derecha">
<a class="volver" href="{{ route('inicio') }}">← Volver al inicio</a>
<div class="tarjeta">
<div class="pestanas" data-activa="iniciar" role="tablist" aria-label="Acceso">
<button type="button" role="tab" id="pestana-iniciar" data-panel="iniciar" aria-controls="iniciar" aria-selected="true">Iniciar sesión</button>
<button type="button" role="tab" id="pestana-registro" data-panel="registro" aria-controls="registro" aria-selected="false" tabindex="-1">Registrarse</button>
</div>

<section id="iniciar" role="tabpanel" aria-labelledby="pestana-iniciar">
<h2>Bienvenido de nuevo</h2>
<p class="subtitulo">Ingresa con tu correo y contraseña.</p>
<form>
<div class="campo"><label for="ini-correo">Correo electrónico</label><input id="ini-correo" type="email" autocomplete="email" placeholder="tucorreo@ejemplo.com" required></div>
<div class="campo"><label for="ini-clave">Contraseña</label><div class="clave"><input id="ini-clave" type="password" autocomplete="current-password" placeholder="Tu contraseña" required><button type="button" class="ojo" aria-pressed="false">Ver</button></div></div>
<div class="fila"><label class="casilla"><input type="checkbox"> Recordarme</label><a href="#">¿Olvidaste tu contraseña?</a></div>
<button class="boton" type="submit"><span class="texto">Iniciar sesión</span><span class="giro" aria-hidden="true"></span></button>
<p class="nota" hidden>Diseño de demostración: este formulario aún no está conectado a un servidor.</p>
</form>
<p class="pie">¿No tienes cuenta? <a href="#registro" data-ir="registro">Regístrate</a></p>
</section>

<section id="registro" role="tabpanel" aria-labelledby="pestana-registro" hidden>
<h2>Crea tu cuenta</h2>
<p class="subtitulo">Solo te tomará un minuto.</p>
<form>
<div class="campo"><label for="reg-nombre">Nombre completo</label><input id="reg-nombre" type="text" autocomplete="name" placeholder="Nombre y apellido" required></div>
<div class="dos-columnas">
<div class="campo"><label for="reg-correo">Correo electrónico</label><input id="reg-correo" type="email" autocomplete="email" placeholder="tucorreo@ejemplo.com" required></div>
<div class="campo"><label for="reg-tel">Teléfono</label><input id="reg-tel" type="tel" autocomplete="tel" placeholder="300 000 0000" required></div>
</div>
<div class="dos-columnas">
<div class="campo"><label for="reg-clave">Contraseña</label><div class="clave"><input id="reg-clave" type="password" autocomplete="new-password" placeholder="Mínimo 8 caracteres" required><button type="button" class="ojo" aria-pressed="false">Ver</button></div>
<div id="fuerza" data-n="0" aria-hidden="true"><i></i><i></i><i></i></div><small id="fuerza-texto">Usa 8+ caracteres, mayúsculas, números y símbolos.</small></div>
<div class="campo"><label for="reg-clave2">Confirmar contraseña</label><div class="clave"><input id="reg-clave2" type="password" autocomplete="new-password" placeholder="Repite la contraseña" required><button type="button" class="ojo" aria-pressed="false">Ver</button></div></div>
</div>
<label class="casilla" style="margin:6px 0 22px"><input type="checkbox" required><span>Acepto los <a href="#">términos y condiciones</a> y la <a href="#">política de privacidad</a>.</span></label>
<button class="boton" type="submit"><span class="texto">Crear cuenta</span><span class="giro" aria-hidden="true"></span></button>
<p class="nota" hidden>Diseño de demostración: este formulario aún no está conectado a un servidor.</p>
</form>
<p class="pie">¿Ya tienes cuenta? <a href="#iniciar" data-ir="iniciar">Inicia sesión</a></p>
</section>
</div>
</main>
@endsection

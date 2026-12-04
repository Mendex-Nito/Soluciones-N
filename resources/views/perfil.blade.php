@extends('layouts.base')

@section('titulo', 'Mi perfil | Soluciones N')
@section('atributos_body', 'class="acceso perfil"')

@push('estilos')
<link rel="stylesheet" href="{{ asset('recursos/acceso.css') }}">
<link rel="stylesheet" href="{{ asset('recursos/perfil.css') }}">
@endpush

@push('scripts_head')
<script src="{{ asset('recursos/js/perfil.js') }}" defer></script>
@endpush

@section('contenido')
@php
    // Pestaña que se abre: la que dejó el controlador o la del formulario con errores.
    $tab = session('tab', ($errors->clave->any() || $errors->eliminar->any()) ? 'seguridad' : 'datos');
    $inicial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($usuario->nombre, 0, 1));
    $roles = $usuario->roles->pluck('tipo_de_rol')->map(fn ($r) => ucfirst($r))->implode(', ');
@endphp
<aside class="lado">
<div class="fondo" aria-hidden="true"><i class="forma-1"></i><i class="forma-2"></i><i class="forma-3"></i></div>
<div class="horizonte" aria-hidden="true"><i style="height:38%;--indice:0"></i><i style="height:62%;--indice:1"></i><i style="height:48%;--indice:2"></i><i style="height:85%;--indice:3"></i><i style="height:55%;--indice:4"></i><i style="height:72%;--indice:5"></i><i style="height:44%;--indice:6"></i></div>
<a class="logotipo" href="{{ route('inicio') }}"><span class="logo-caja">LOGO</span>Soluciones N</a>
<div class="mensaje">
<div class="avatar" aria-hidden="true"><span>{{ $inicial }}</span></div>
<div class="franja crece"></div>
<h1><span class="palabra" style="--orden:0">Tu</span> <span class="palabra" style="--orden:1">perfil,</span> <span class="palabra" style="--orden:2">a</span> <span class="palabra" style="--orden:3">tu</span> <span class="palabra" style="--orden:4">medida</span></h1>
<p>Mantén tus datos al día para recibir tus cotizaciones y respuestas sin demoras.</p>
<ul>
<li>Cuenta: {{ $roles ?: 'Sin rol' }}</li>
<li>Miembro desde {{ $usuario->fecha_registro?->format('d/m/Y') }}</li>
<li>{{ $usuario->correo }}</li>
</ul>
</div>
<small>© {{ date('Y') }} Soluciones N</small>
</aside>

<main class="derecha">
<a class="volver" href="{{ $usuario->tieneRol('administrador') ? route('admin.panel') : route('inicio') }}">← Volver</a>
<div class="tarjeta">
@if (session('exito'))
<div class="alerta-ok" role="status">{{ session('exito') }}</div>
@endif

{{-- data-activa usa los valores iniciar/registro porque asi desliza el fondo de las pestañas en acceso.css --}}
<div class="pestanas" data-activa="{{ $tab === 'seguridad' ? 'registro' : 'iniciar' }}" data-inicial="{{ $tab }}" role="tablist" aria-label="Mi perfil">
<button type="button" role="tab" id="pestana-datos" data-panel="datos" aria-controls="datos" aria-selected="{{ $tab === 'datos' ? 'true' : 'false' }}" @if ($tab !== 'datos') tabindex="-1" @endif>Mis datos</button>
<button type="button" role="tab" id="pestana-seguridad" data-panel="seguridad" aria-controls="seguridad" aria-selected="{{ $tab === 'seguridad' ? 'true' : 'false' }}" @if ($tab !== 'seguridad') tabindex="-1" @endif>Seguridad</button>
</div>

<section id="datos" role="tabpanel" aria-labelledby="pestana-datos" @if ($tab !== 'datos') hidden @endif>
<h2>Personaliza tu perfil</h2>
<p class="subtitulo">Actualiza tu información de contacto.</p>
<form method="POST" action="{{ route('perfil.actualizar') }}">
@csrf
@method('PUT')
<div class="campo"><label for="per-nombre">Nombre completo</label><input id="per-nombre" name="nombre" type="text" maxlength="50" autocomplete="name" value="{{ old('nombre', $usuario->nombre) }}" required>
@error('nombre', 'datos')<small class="error-campo">{{ $message }}</small>@enderror</div>
<div class="dos-columnas">
<div class="campo"><label for="per-correo">Correo electrónico</label><input id="per-correo" name="correo" type="email" maxlength="100" autocomplete="email" value="{{ old('correo', $usuario->correo) }}" required>
@error('correo', 'datos')<small class="error-campo">{{ $message }}</small>@enderror</div>
<div class="campo"><label for="per-tel">Teléfono</label><input id="per-tel" name="telefono" type="tel" maxlength="20" autocomplete="tel" value="{{ old('telefono', $usuario->telefono) }}" required>
@error('telefono', 'datos')<small class="error-campo">{{ $message }}</small>@enderror</div>
</div>
<button class="boton" type="submit"><span class="texto">Guardar cambios</span><span class="giro" aria-hidden="true"></span></button>
</form>
</section>

<section id="seguridad" role="tabpanel" aria-labelledby="pestana-seguridad" @if ($tab !== 'seguridad') hidden @endif>
<h2>Seguridad de tu cuenta</h2>
<p class="subtitulo">Cambia tu contraseña cuando lo necesites.</p>
<form method="POST" action="{{ route('perfil.password') }}">
@csrf
@method('PUT')
<div class="campo"><label for="per-actual">Contraseña actual</label><div class="clave"><input id="per-actual" name="current_password" type="password" autocomplete="current-password" required><button type="button" class="ojo" aria-pressed="false">Ver</button></div>
@error('current_password', 'clave')<small class="error-campo">{{ $message }}</small>@enderror</div>
<div class="dos-columnas">
<div class="campo"><label for="per-clave">Nueva contraseña</label><div class="clave"><input id="per-clave" name="password" type="password" autocomplete="new-password" placeholder="Mínimo 8 caracteres" required><button type="button" class="ojo" aria-pressed="false">Ver</button></div>
<div id="fuerza" data-n="0" aria-hidden="true"><i></i><i></i><i></i></div><small id="fuerza-texto">Usa 8+ caracteres, mayúsculas, números y símbolos.</small>
@error('password', 'clave')<small class="error-campo">{{ $message }}</small>@enderror</div>
<div class="campo"><label for="per-clave2">Confirmar contraseña</label><div class="clave"><input id="per-clave2" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Repite la contraseña" required><button type="button" class="ojo" aria-pressed="false">Ver</button></div></div>
</div>
<button class="boton" type="submit"><span class="texto">Cambiar contraseña</span><span class="giro" aria-hidden="true"></span></button>
</form>

<details class="peligro" @if ($errors->eliminar->any()) open @endif>
<summary>Eliminar mi cuenta</summary>
<div class="peligro-cuerpo">
<p>Se borrarán tu cuenta y todo lo asociado (postulaciones, cotizaciones y publicaciones). Esta acción no se puede deshacer.</p>
<form method="POST" action="{{ route('perfil.eliminar') }}" data-confirmar="¿Seguro que quieres eliminar tu cuenta? Esta acción no se puede deshacer.">
@csrf
@method('DELETE')
<div class="campo"><label for="per-eliminar">Escribe tu contraseña para confirmar</label><div class="clave"><input id="per-eliminar" name="current_password" type="password" autocomplete="current-password" required><button type="button" class="ojo" aria-pressed="false">Ver</button></div>
@error('current_password', 'eliminar')<small class="error-campo">{{ $message }}</small>@enderror</div>
<label class="casilla" style="margin:6px 0 18px"><input type="checkbox" name="confirmo" value="1" required><span>Entiendo que mi cuenta se eliminará de forma permanente.</span></label>
@error('confirmo', 'eliminar')<small class="error-campo" style="margin-top:-10px;margin-bottom:14px">{{ $message }}</small>@enderror
<button class="boton boton-peligro" type="submit"><span class="texto">Eliminar mi cuenta</span><span class="giro" aria-hidden="true"></span></button>
</form>
</div>
</details>
</section>
</div>
</main>
@endsection

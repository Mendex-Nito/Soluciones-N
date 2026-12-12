@php
    $u = Auth::user();
    $inicial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($u->nombre, 0, 1));
    $primerNombre = \Illuminate\Support\Str::before($u->nombre, ' ');
@endphp
<div class="cuenta" data-cuenta>
  <button type="button" class="cuenta-boton" aria-haspopup="menu" aria-expanded="false" aria-controls="menu-cuenta">
    <span class="cuenta-avatar" aria-hidden="true">{{ $inicial }}</span>
    <span class="cuenta-nombre">{{ $primerNombre }}</span>
    <svg class="cuenta-flecha" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
  </button>

  <div class="cuenta-menu" id="menu-cuenta" role="menu" aria-label="Mi cuenta">
    <div class="cuenta-cabecera">
      <strong>{{ $u->nombre }}</strong>
      <small>{{ $u->correo }}</small>
    </div>

    <a role="menuitem" href="{{ route('perfil') }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
      Editar perfil
    </a>

    <a role="menuitem" href="{{ route('cotizacion.index') }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6"/><path d="M8 13h8M8 17h5"/></svg>
      Mis cotizaciones
    </a>

    @if ($u->tieneRol('administrador'))
      <a role="menuitem" href="{{ route('admin.panel') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
        Panel de administración
      </a>
    @endif

    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" role="menuitem" class="cuenta-salir">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/></svg>
        Salir
      </button>
    </form>
  </div>
</div>

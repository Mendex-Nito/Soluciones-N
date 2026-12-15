@extends('layouts.admin')

@section('titulo', 'Servicios')

@section('contenido')
<div class="adm-encabezado">
  <h1>Servicios</h1>
  <a class="btn btn-primario" href="{{ route('admin.servicios.create') }}">+ Nuevo servicio</a>
</div>

<form class="adm-buscar" method="GET" action="{{ route('admin.servicios.index') }}">
  <input type="search" name="q" value="{{ $buscar }}" placeholder="Buscar por nombre…" aria-label="Buscar servicio">
  <button class="btn btn-azul" type="submit">Buscar</button>
  @if ($buscar !== '')
    <a class="btn btn-contorno" href="{{ route('admin.servicios.index') }}">Limpiar</a>
  @endif
</form>

<div class="tabla-caja">
  <table class="tabla">
    <thead>
      <tr>
        <th>Nombre</th>
        <th>Valor por m²</th>
        <th>Materiales</th>
        <th>Estado</th>
        <th>En cotizaciones</th>
        <th class="der">Acciones</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($servicios as $servicio)
        <tr>
          <td>
            <div class="celda-servicio">
              @if ($servicio->imagen_url)
                <img class="miniatura" src="{{ $servicio->imagen_url }}" alt="">
              @endif
              <div>
                <strong>{{ $servicio->nombre }}</strong>
                @if ($servicio->descripcion)
                  <small>{{ Str::limit($servicio->descripcion, 90) }}</small>
                @endif
              </div>
            </div>
          </td>
          <td>${{ number_format($servicio->precio_m2, 0, ',', '.') }}</td>
          <td>{{ $servicio->materiales_count }}</td>
          <td><span class="insignia insignia-{{ $servicio->estado }}">{{ ucfirst($servicio->estado) }}</span></td>
          <td>{{ $servicio->detalles_count }}</td>
          <td class="der">
            <a class="btn btn-contorno-azul" href="{{ route('admin.servicios.edit', $servicio) }}">Editar</a>
            <form class="en-linea" method="POST" action="{{ route('admin.servicios.destroy', $servicio) }}"
                  onsubmit="return confirm('¿Eliminar el servicio &quot;{{ e($servicio->nombre) }}&quot;? Esta acción no se puede deshacer.');">
              @csrf
              @method('DELETE')
              <button class="btn btn-peligro" type="submit">Eliminar</button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="6" class="vacio">
            {{ $buscar !== '' ? 'No hay servicios que coincidan con tu búsqueda.' : 'Aún no hay servicios. Crea el primero con el botón "Nuevo servicio".' }}
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

@if ($servicios->hasPages())
  {{ $servicios->links('pagination::default') }}
@endif
@endsection

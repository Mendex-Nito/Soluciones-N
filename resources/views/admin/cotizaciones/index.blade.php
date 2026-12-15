@extends('layouts.admin')

@section('titulo', 'Cotizaciones')

@section('contenido')
<div class="adm-encabezado">
  <h1>Cotizaciones</h1>
</div>

<form class="adm-buscar" method="GET" action="{{ route('admin.cotizaciones.index') }}">
  <label class="campo-buscar">
    <span>Buscar</span>
    <input type="search" name="q" value="{{ $buscar }}" placeholder="Cotizante, correo, servicio, material o N.º de cotización…" list="lista-servicios" autocomplete="off">
    <datalist id="lista-servicios">
      @foreach ($servicios as $nombreServicio)
        <option value="{{ $nombreServicio }}"></option>
      @endforeach
    </datalist>
  </label>
  <label class="campo-estado">
    <span>Estado</span>
    <select name="estado">
      <option value="">Todos los estados</option>
      @foreach (\App\Models\Cotizacion::ESTADOS as $clave => $etiqueta)
        <option value="{{ $clave }}" @selected($estado === $clave)>{{ $etiqueta }}</option>
      @endforeach
    </select>
  </label>
  <button class="btn btn-azul" type="submit">Filtrar</button>
  @if ($buscar !== '' || $estado !== '')
    <a class="btn btn-contorno" href="{{ route('admin.cotizaciones.index') }}">Limpiar</a>
  @endif
</form>

@if ($buscar !== '' || $estado !== '')
  <p class="resultado-busqueda">
    <strong>{{ $cotizaciones->total() }}</strong> {{ $cotizaciones->total() === 1 ? 'cotización' : 'cotizaciones' }}
    de <strong>{{ $cotizantes }}</strong> {{ $cotizantes === 1 ? 'cotizante distinto' : 'cotizantes distintos' }}
  </p>
@endif

<div class="tabla-caja">
  <table class="tabla">
    <thead>
      <tr>
        <th>N.º</th>
        <th>Cotizante</th>
        <th>Fecha</th>
        <th>Servicios</th>
        <th>Total estimado</th>
        <th>Estado</th>
        <th>Correo</th>
        <th class="der">Detalle</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($cotizaciones as $cotizacion)
        <tr>
          <td><strong>#{{ $cotizacion->id_cotizacion }}</strong></td>
          <td>
            <strong>{{ $cotizacion->usuario?->nombre }}</strong>
            <small>{{ $cotizacion->usuario?->correo }}</small>
          </td>
          <td>{{ $cotizacion->fecha?->format('d/m/Y') }}</td>
          <td>
            {{ $cotizacion->detalles_count }}
            <small>{{ $cotizacion->detalles->pluck('servicio.nombre')->filter()->unique()->implode(', ') }}</small>
          </td>
          <td>${{ number_format($cotizacion->total_estimado, 0, ',', '.') }}</td>
          <td><span class="insignia insignia-{{ $cotizacion->estado }}">{{ $cotizacion->estado_etiqueta }}</span></td>
          <td>{{ $cotizacion->correo_enviado ? '✓ Enviado' : '✗ No enviado' }}</td>
          <td class="der"><a class="btn btn-contorno-azul" href="{{ route('admin.cotizaciones.show', $cotizacion) }}">Ver</a></td>
        </tr>
      @empty
        <tr><td colspan="8" class="vacio">No hay cotizaciones que coincidan.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@if ($cotizaciones->hasPages())
  {{ $cotizaciones->links('pagination::default') }}
@endif
@endsection

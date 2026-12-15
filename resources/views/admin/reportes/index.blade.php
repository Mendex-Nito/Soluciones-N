@extends('layouts.admin')

@section('titulo', 'Reportes')

@section('contenido')
@php
  $pesos = fn ($valor) => '$' . number_format((float) $valor, 0, ',', '.');
  $hayFiltros = $filtros['q'] !== '' || $filtros['estado'] !== '' || $filtros['desde'] !== '' || $filtros['hasta'] !== '';
@endphp

<div class="adm-encabezado">
  <h1>Reporte de cotizaciones</h1>
  <a class="btn btn-primario" href="{{ route('admin.reportes.pdf', array_filter($filtros)) }}">Descargar PDF</a>
</div>

@if ($errors->any())
  <div class="alerta alerta-error" role="alert">
    @foreach ($errors->all() as $mensaje)<div>{{ $mensaje }}</div>@endforeach
  </div>
@endif

<form class="adm-buscar" method="GET" action="{{ route('admin.reportes.index') }}">
  <label class="campo-buscar">
    <span>Buscar</span>
    <input type="search" name="q" value="{{ $filtros['q'] }}" placeholder="Cotizante, correo, servicio, material o N.º…" autocomplete="off">
  </label>
  <label class="campo-estado">
    <span>Estado</span>
    <select name="estado">
      <option value="">Todos los estados</option>
      @foreach (\App\Models\Cotizacion::ESTADOS as $clave => $etiqueta)
        <option value="{{ $clave }}" @selected($filtros['estado'] === $clave)>{{ $etiqueta }}</option>
      @endforeach
    </select>
  </label>
  <label class="campo-fecha">
    <span>Desde</span>
    <input type="date" name="desde" value="{{ $filtros['desde'] }}">
  </label>
  <label class="campo-fecha">
    <span>Hasta</span>
    <input type="date" name="hasta" value="{{ $filtros['hasta'] }}">
  </label>
  <button class="btn btn-azul" type="submit">Filtrar</button>
  @if ($hayFiltros)
    <a class="btn btn-contorno" href="{{ route('admin.reportes.index') }}">Limpiar</a>
  @endif
</form>

<div class="resumen-cajas">
  <div class="caja-dato"><span>Cotizaciones</span><strong>{{ number_format($totales['cantidad'], 0, ',', '.') }}</strong></div>
  <div class="caja-dato"><span>Cotizantes distintos</span><strong>{{ number_format($totales['cotizantes'], 0, ',', '.') }}</strong></div>
  <div class="caja-dato"><span>Total estimado</span><strong>{{ $pesos($totales['total']) }}</strong></div>
</div>

@if ($totales['porEstado']->isNotEmpty())
  <div class="resumen-estados">
    @foreach (\App\Models\Cotizacion::ESTADOS as $clave => $etiqueta)
      @if ($totales['porEstado']->has($clave))
        <span class="insignia insignia-{{ $clave }}">{{ $etiqueta }}: {{ number_format((int) $totales['porEstado'][$clave]->cantidad, 0, ',', '.') }} · {{ $pesos($totales['porEstado'][$clave]->total) }}</span>
      @endif
    @endforeach
  </div>
@endif

@if ($totales['cantidad'] > $maxPdf)
  <p class="subtexto">El PDF incluye las {{ number_format($maxPdf, 0, ',', '.') }} cotizaciones más recientes de este reporte (los totales sí cuentan todas). Usa más filtros para obtener el resto.</p>
@endif
<p class="subtexto">El total suma todas las cotizaciones filtradas, también las rechazadas y canceladas: filtra por estado para ver solo las aprobadas.</p>

<div class="tabla-caja">
  <table class="tabla">
    <thead>
      <tr>
        <th>N.º</th>
        <th>Fecha</th>
        <th>Cotizante</th>
        <th>Servicios</th>
        <th>Estado</th>
        <th class="der">Total estimado</th>
        <th class="der">Detalle</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($cotizaciones as $cotizacion)
        <tr>
          <td><strong>#{{ $cotizacion->id_cotizacion }}</strong></td>
          <td>{{ $cotizacion->fecha?->format('d/m/Y') }}</td>
          <td>
            <strong>{{ $cotizacion->usuario?->nombre }}</strong>
            <small>{{ $cotizacion->usuario?->correo }}</small>
          </td>
          <td><small>{{ $cotizacion->detalles->pluck('servicio.nombre')->filter()->unique()->implode(', ') }}</small></td>
          <td><span class="insignia insignia-{{ $cotizacion->estado }}">{{ $cotizacion->estado_etiqueta }}</span></td>
          <td class="der">{{ $pesos($cotizacion->total_estimado) }}</td>
          <td class="der"><a class="btn btn-contorno-azul" href="{{ route('admin.cotizaciones.show', $cotizacion) }}">Ver</a></td>
        </tr>
      @empty
        <tr><td colspan="7" class="vacio">No hay cotizaciones que coincidan.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@if ($cotizaciones->hasPages())
  {{ $cotizaciones->links('pagination::default') }}
@endif
@endsection

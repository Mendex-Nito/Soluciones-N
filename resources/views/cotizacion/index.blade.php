@extends('layouts.cliente')

@section('titulo', 'Mis cotizaciones')

@section('contenido')
<div class="adm-encabezado">
  <h1>Mis cotizaciones</h1>
  <a class="btn btn-primario" href="{{ route('cotizacion.crear') }}">+ Nueva cotización</a>
</div>

<div class="tabla-caja">
  <table class="tabla">
    <thead>
      <tr>
        <th>N.º</th>
        <th>Fecha</th>
        <th>Servicios</th>
        <th>Total estimado</th>
        <th>Estado</th>
        <th class="der">Detalle</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($cotizaciones as $cotizacion)
        <tr>
          <td><strong>#{{ $cotizacion->id_cotizacion }}</strong></td>
          <td>{{ $cotizacion->fecha?->format('d/m/Y') }}</td>
          <td>{{ $cotizacion->detalles_count }}</td>
          <td>${{ number_format($cotizacion->total_estimado, 0, ',', '.') }}</td>
          <td><span class="insignia insignia-{{ $cotizacion->estado }}">{{ $cotizacion->estado_etiqueta }}</span></td>
          <td class="der">
            <a class="btn btn-contorno-azul" href="{{ route('cotizacion.mostrar', $cotizacion) }}">Ver</a>
            <a class="btn btn-contorno-azul" href="{{ route('cotizacion.pdf', $cotizacion) }}" title="Descargar la cotización #{{ $cotizacion->id_cotizacion }} en PDF">PDF</a>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="vacio">Aún no has pedido cotizaciones. Elige un servicio y solicita la primera.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@if ($cotizaciones->hasPages())
  {{ $cotizaciones->links('pagination::default') }}
@endif
@endsection

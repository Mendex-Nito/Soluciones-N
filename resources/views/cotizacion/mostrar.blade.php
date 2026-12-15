@extends('layouts.cliente')

@section('titulo', 'Cotización #' . $cotizacion->id_cotizacion)

@section('contenido')
<div class="adm-encabezado">
  <h1>Cotización #{{ $cotizacion->id_cotizacion }}</h1>
  <span class="insignia insignia-{{ $cotizacion->estado }} insignia-grande">{{ $cotizacion->estado_etiqueta }}</span>
</div>

<p class="subtexto">
  Solicitada el {{ $cotizacion->fecha?->format('d/m/Y') }} ·
  {{ $cotizacion->correo_enviado ? 'Te enviamos el detalle a tu correo.' : 'No se envió el correo de confirmación.' }}
</p>

<div class="tabla-caja">
  <table class="tabla">
    <thead>
      <tr>
        <th>Servicio</th>
        <th>Material</th>
        <th class="der">Medidas</th>
        <th class="der">Valores unitarios</th>
        <th class="der">Subtotal</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($cotizacion->detalles as $detalle)
        <tr>
          <td><strong>{{ $detalle->servicio?->nombre }}</strong></td>
          <td>{{ $detalle->material ?: '—' }}</td>
          <td class="der">{{ $detalle->medidas }}</td>
          <td class="der">
            @foreach ($detalle->lineasValor() as $linea)
              <small class="desglose">{{ $linea }}</small>
            @endforeach
          </td>
          <td class="der">${{ number_format($detalle->subtotal, 0, ',', '.') }}</td>
        </tr>
      @endforeach
    </tbody>
    <tfoot>
      <tr>
        <td colspan="4" class="der total-fila">Total estimado</td>
        <td class="der total-fila total-valor">${{ number_format($cotizacion->total_estimado, 0, ',', '.') }}</td>
      </tr>
    </tfoot>
  </table>
</div>

<div class="acciones-form">
  <a class="btn btn-contorno-azul" href="{{ route('cotizacion.index') }}">← Volver a mis cotizaciones</a>
  <a class="btn btn-primario" href="{{ route('cotizacion.pdf', $cotizacion) }}">Descargar PDF</a>
  @if ($cotizacion->estado === 'pendiente')
    <form class="en-linea" method="POST" action="{{ route('cotizacion.cancelar', $cotizacion) }}"
          onsubmit="return confirm('¿Cancelar esta cotización?');">
      @csrf
      <button class="btn btn-peligro" type="submit">Cancelar cotización</button>
    </form>
  @endif
</div>
@endsection

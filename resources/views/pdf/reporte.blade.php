<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Reporte de cotizaciones</title>
  @include('pdf._estilos')
</head>
<body>
  @php
    $pesos = fn ($valor) => '$' . number_format((float) $valor, 0, ',', '.');
    $hayFiltros = $filtros['q'] !== '' || $filtros['estado'] !== '' || $filtros['desde'] !== '' || $filtros['hasta'] !== '';
  @endphp

  <table class="linea-azul">
    <tr>
      <td>
        <div class="marca">SOLUCIONES N</div>
        <div class="sub">Constructora</div>
      </td>
      <td class="der">
        <div class="titulo">Reporte de cotizaciones</div>
        <div class="sub">Generado el {{ now()->format('d/m/Y') }}</div>
      </td>
    </tr>
  </table>

  <p class="suave">
    <strong>Filtros:</strong>
    @if ($hayFiltros)
      @if ($filtros['q'] !== '') Búsqueda "{{ $filtros['q'] }}" · @endif
      @if ($filtros['estado'] !== '') Estado: {{ \App\Models\Cotizacion::ESTADOS[$filtros['estado']] }} · @endif
      @if ($filtros['desde'] !== '') Desde {{ \Illuminate\Support\Carbon::parse($filtros['desde'])->format('d/m/Y') }} · @endif
      @if ($filtros['hasta'] !== '') Hasta {{ \Illuminate\Support\Carbon::parse($filtros['hasta'])->format('d/m/Y') }} @endif
    @else
      Sin filtros (todas las cotizaciones)
    @endif
  </p>

  <table class="cajas">
    <tr>
      <td><div class="chica">Cotizaciones</div><div class="caja-num">{{ number_format($totales['cantidad'], 0, ',', '.') }}</div></td>
      <td><div class="chica">Cotizantes distintos</div><div class="caja-num">{{ number_format($totales['cotizantes'], 0, ',', '.') }}</div></td>
      <td><div class="chica">Total estimado</div><div class="caja-num">{{ $pesos($totales['total']) }}</div></td>
    </tr>
  </table>

  <h2>Resumen por estado</h2>
  <table class="detalle">
    <thead>
      <tr><th>Estado</th><th class="der">Cotizaciones</th><th class="der">Total estimado</th></tr>
    </thead>
    <tbody>
      @foreach (\App\Models\Cotizacion::ESTADOS as $clave => $etiqueta)
        @if ($totales['porEstado']->has($clave))
          <tr>
            <td>{{ $etiqueta }}</td>
            <td class="der">{{ number_format((int) $totales['porEstado'][$clave]->cantidad, 0, ',', '.') }}</td>
            <td class="der">{{ $pesos($totales['porEstado'][$clave]->total) }}</td>
          </tr>
        @endif
      @endforeach
      @if ($totales['porEstado']->isEmpty())
        <tr><td colspan="3" class="suave">No hay cotizaciones con estos filtros.</td></tr>
      @endif
    </tbody>
  </table>

  <h2>Detalle</h2>
  <table class="detalle">
    <thead>
      <tr>
        <th>N.º</th>
        <th>Fecha</th>
        <th>Cotizante</th>
        <th>Servicios</th>
        <th>Estado</th>
        <th class="der">Total estimado</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($cotizaciones as $cotizacion)
        <tr>
          <td><strong>#{{ $cotizacion->id_cotizacion }}</strong></td>
          <td>{{ $cotizacion->fecha?->format('d/m/Y') }}</td>
          <td>{{ $cotizacion->usuario?->nombre }}<br><span class="chica">{{ $cotizacion->usuario?->correo }}</span></td>
          <td class="chica">{{ $cotizacion->detalles->pluck('servicio.nombre')->filter()->unique()->implode(', ') }}</td>
          <td>{{ $cotizacion->estado_etiqueta }}</td>
          <td class="der">{{ $pesos($cotizacion->total_estimado) }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  @if ($totales['cantidad'] > $cotizaciones->count())
    <p class="nota">
      <strong>Aviso:</strong> hay {{ number_format($totales['cantidad'], 0, ',', '.') }} cotizaciones con estos filtros y este PDF muestra las
      {{ number_format($cotizaciones->count(), 0, ',', '.') }} más recientes. Los totales de arriba sí incluyen todas.
      Usa más filtros (fechas, estado) para obtener el resto.
    </p>
  @endif
  <p class="nota">El total estimado suma todas las cotizaciones del reporte, incluidas las rechazadas y canceladas. Filtra por estado para ver, por ejemplo, solo las aprobadas.</p>
</body>
</html>

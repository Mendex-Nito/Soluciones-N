<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Cotización N.º {{ $cotizacion->id_cotizacion }}</title>
  @include('pdf._estilos')
</head>
<body>
  <table class="linea-azul">
    <tr>
      <td>
        <div class="marca">SOLUCIONES N</div>
        <div class="sub">Constructora</div>
      </td>
      <td class="der">
        <div class="titulo">Cotización N.º {{ $cotizacion->id_cotizacion }}</div>
        <span class="estado estado-{{ $cotizacion->estado }}">{{ $cotizacion->estado_etiqueta }}</span>
      </td>
    </tr>
  </table>

  <table class="datos">
    <tr><td class="et">Cotizante</td><td><strong>{{ $cotizacion->usuario?->nombre }}</strong></td></tr>
    <tr><td class="et">Correo</td><td>{{ $cotizacion->usuario?->correo }}</td></tr>
    @if ($cotizacion->usuario?->telefono)
      <tr><td class="et">Teléfono</td><td>{{ $cotizacion->usuario->telefono }}</td></tr>
    @endif
    <tr><td class="et">Fecha</td><td>{{ $cotizacion->fecha?->format('d/m/Y') }}</td></tr>
  </table>

  <table class="detalle">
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
          <td class="der chica">
            @foreach ($detalle->lineasValor() as $linea)
              {{ $linea }}@if (! $loop->last)<br>@endif
            @endforeach
          </td>
          <td class="der">${{ number_format((float) $detalle->subtotal, 0, ',', '.') }}</td>
        </tr>
      @endforeach
      <tr class="total">
        <td colspan="4" class="der">Total estimado</td>
        <td class="der">${{ number_format((float) $cotizacion->total_estimado, 0, ',', '.') }}</td>
      </tr>
    </tbody>
  </table>

  <p class="nota">
    Este valor es un estimado calculado con el valor por m² de cada servicio y el valor por unidad (m² o ml) de cada material,
    vigentes al momento de la solicitud. El valor definitivo se confirma después de revisar la solicitud.
  </p>
</body>
</html>

<!doctype html>
<html lang="es">
<body style="margin:0;padding:24px;background:#EEF1F5;font-family:Arial,Helvetica,sans-serif;color:#0B2536">
  <div style="max-width:620px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden">
    <div style="background:#0077B6;color:#fff;padding:20px 28px;font-size:20px;font-weight:bold">Soluciones N</div>
    <div style="padding:28px">
      <h2 style="margin:0 0 8px">¡Hola, {{ $cotizacion->usuario->nombre }}!</h2>
      <p style="margin:0 0 20px;line-height:1.5">Recibimos tu solicitud de cotización <strong>N.º {{ $cotizacion->id_cotizacion }}</strong> el {{ $cotizacion->fecha->format('d/m/Y') }}. Nuestro equipo la revisará y te contactará pronto.</p>

      <table style="width:100%;border-collapse:collapse;font-size:14px">
        <thead>
          <tr style="background:#EEF1F5;text-align:left">
            <th style="padding:10px">Servicio</th>
            <th style="padding:10px">Material</th>
            <th style="padding:10px;text-align:right">Medidas</th>
            <th style="padding:10px;text-align:right">Valores unitarios</th>
            <th style="padding:10px;text-align:right">Subtotal</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($cotizacion->detalles as $detalle)
            <tr>
              <td style="padding:10px;border-top:1px solid #E3E8EE">{{ $detalle->servicio?->nombre }}</td>
              <td style="padding:10px;border-top:1px solid #E3E8EE">{{ $detalle->material ?: '—' }}</td>
              <td style="padding:10px;border-top:1px solid #E3E8EE;text-align:right">{{ $detalle->medidas }}</td>
              <td style="padding:10px;border-top:1px solid #E3E8EE;text-align:right;font-size:13px;color:#4A5568">{!! implode('<br>', array_map('e', $detalle->lineasValor())) !!}</td>
              <td style="padding:10px;border-top:1px solid #E3E8EE;text-align:right">${{ number_format($detalle->subtotal, 0, ',', '.') }}</td>
            </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr>
            <td colspan="4" style="padding:12px 10px;border-top:2px solid #0077B6;text-align:right;font-weight:bold">Total estimado</td>
            <td style="padding:12px 10px;border-top:2px solid #0077B6;text-align:right;font-weight:bold;color:#0077B6">${{ number_format($cotizacion->total_estimado, 0, ',', '.') }}</td>
          </tr>
        </tfoot>
      </table>

      <p style="margin:20px 0 0;font-size:13px;color:#4A5568;line-height:1.5">Este valor es un estimado calculado con el valor por m² de cada servicio y el valor por unidad (m² o ml) de cada material. El valor definitivo se confirma después de revisar tu solicitud.</p>
    </div>
  </div>
</body>
</html>

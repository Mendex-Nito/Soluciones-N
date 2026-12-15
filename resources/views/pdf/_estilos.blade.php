{{-- Estilos de los PDF. dompdf entiende CSS 2.1: sin flex ni grid, por eso todo se arma con tablas. --}}
<style>
  @page { margin: 30px 34px 50px 34px; }
  body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #0B2536; }
  table { width: 100%; border-collapse: collapse; }
  .marca { font-size: 19px; font-weight: bold; color: #0077B6; }
  .sub { font-size: 9px; color: #7D8597; }
  .titulo { font-size: 15px; font-weight: bold; }
  .der { text-align: right; }
  .suave { color: #4A5568; }
  .chica { font-size: 8.5px; color: #4A5568; }
  .linea-azul { border-bottom: 2px solid #0077B6; padding-bottom: 8px; }
  .estado { font-weight: bold; padding: 2px 8px; border: 1px solid #7D8597; color: #4A5568; }
  .estado-pendiente { color: #8A5A00; border-color: #FCA311; }
  .estado-revision { color: #0077B6; border-color: #0077B6; }
  .estado-aprobada { color: #1E6B34; border-color: #1E6B34; }
  .estado-rechazada, .estado-cancelada { color: #B3261E; border-color: #B3261E; }
  table.datos { margin: 14px 0 12px 0; }
  table.datos td { padding: 3px 0; }
  table.datos td.et { width: 90px; color: #7D8597; }
  table.cajas { margin: 12px 0; }
  table.cajas td { width: 33%; padding: 8px 10px; border: 1px solid #D6DCE4; background: #F3F6F9; }
  .caja-num { font-size: 15px; font-weight: bold; color: #0077B6; }
  table.detalle { margin-top: 6px; }
  table.detalle th { background: #0077B6; color: #FFFFFF; text-align: left; padding: 6px 7px; font-size: 8.5px; }
  table.detalle th.der { text-align: right; }
  table.detalle td { padding: 6px 7px; border-bottom: 1px solid #E3E8EE; vertical-align: top; }
  table.detalle tr.total td { border-top: 2px solid #0077B6; border-bottom: none; font-weight: bold; font-size: 11px; }
  h2 { font-size: 11px; margin: 14px 0 4px 0; color: #0B2536; }
  .nota { margin-top: 16px; font-size: 8.5px; color: #4A5568; line-height: 1.5; }
</style>

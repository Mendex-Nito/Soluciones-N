@extends('layouts.admin')

@section('titulo', 'Cotización #' . $cotizacion->id_cotizacion)

@section('contenido')
<div class="adm-encabezado">
  <h1>Cotización #{{ $cotizacion->id_cotizacion }}</h1>
  <span class="insignia insignia-{{ $cotizacion->estado }} insignia-grande">{{ $cotizacion->estado_etiqueta }}</span>
</div>

<div class="ficha-cliente">
  <div><span>Cliente</span><strong>{{ $cotizacion->usuario?->nombre }}</strong></div>
  <div><span>Correo</span><strong>{{ $cotizacion->usuario?->correo }}</strong></div>
  <div><span>Teléfono</span><strong>{{ $cotizacion->usuario?->telefono ?: '—' }}</strong></div>
  <div><span>Fecha</span><strong>{{ $cotizacion->fecha?->format('d/m/Y') }}</strong></div>
  <div><span>Correo de confirmación</span><strong>{{ $cotizacion->correo_enviado ? 'Enviado' : 'No enviado' }}</strong></div>
</div>

<div class="tabla-caja">
  <table class="tabla">
    <thead>
      <tr>
        <th>Servicio</th>
        <th>Material</th>
        <th class="der">m²</th>
        <th class="der">Valor por m²</th>
        <th class="der">Subtotal</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($cotizacion->detalles as $detalle)
        <tr>
          <td><strong>{{ $detalle->servicio?->nombre }}</strong></td>
          <td>{{ $detalle->material ?: '—' }}</td>
          <td class="der">{{ rtrim(rtrim(number_format((float) $detalle->metros, 2, ',', '.'), '0'), ',') }}</td>
          <td class="der">
            ${{ number_format($detalle->precio_m2, 0, ',', '.') }}
            @if ($detalle->material)
              <small class="desglose">servicio ${{ number_format((float) $detalle->precio_servicio_m2, 0, ',', '.') }} + material ${{ number_format((float) $detalle->precio_material_m2, 0, ',', '.') }}</small>
            @endif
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

<form class="formulario formulario-estado" method="POST" action="{{ route('admin.cotizaciones.estado', $cotizacion) }}">
  @csrf
  @method('PATCH')
  <div class="campo">
    <label for="estado">Cambiar estado</label>
    <select id="estado" name="estado" required>
      @foreach (\App\Models\Cotizacion::ESTADOS as $clave => $etiqueta)
        <option value="{{ $clave }}" @selected($cotizacion->estado === $clave)>{{ $etiqueta }}</option>
      @endforeach
    </select>
    @error('estado')<small class="error-campo">{{ $message }}</small>@enderror
  </div>
  <div class="acciones-form">
    <button class="btn btn-primario" type="submit">Actualizar estado</button>
    <a class="btn btn-contorno-azul" href="{{ route('admin.cotizaciones.index') }}">← Volver al listado</a>
  </div>
</form>
@endsection

@extends('layouts.cliente')

@section('titulo', 'Cotizar')

@push('scripts')
<script src="{{ asset('recursos/js/cotizar.js') }}" defer></script>
@endpush

@section('contenido')
<div class="adm-encabezado">
  <h1>Solicita tu cotización</h1>
</div>
<p class="subtexto">Elige el servicio, el material y los metros que necesitas. El valor se calcula al instante: los m² por el valor del servicio más el material, que se cobra por m² o por metro lineal (ml) según el que elijas. Puedes buscar el material escribiendo su nombre. Si quieres cotizar más de un servicio, agrégalo con el botón de abajo.</p>

@if ($errors->any())
  <div class="alerta alerta-error" role="alert">
    <ul class="lista-errores">
      @foreach ($errors->all() as $mensaje)
        <li>{{ $mensaje }}</li>
      @endforeach
    </ul>
  </div>
@endif

@if (empty($servicios))
  <p class="sin-servicios">Aún no hay servicios disponibles para cotizar. Vuelve pronto.</p>
@else
  <form method="POST" action="{{ route('cotizacion.guardar') }}" id="form-cotizacion">
    @csrf
    <div class="cot-grid">
      <div>
        <div id="cot-lineas" class="cot-lista"></div>
        <button type="button" id="cot-agregar" class="btn btn-contorno-azul agregar-servicio">+ Agregar otro servicio</button>
      </div>

      <aside class="resumen" aria-live="polite">
        <h2>Resumen</h2>
        <p id="cot-cuenta" class="resumen-cuenta">0 servicios listos</p>
        <p class="resumen-etiqueta">Total estimado</p>
        <p id="cot-total" class="total">$ 0</p>
        <button id="cot-enviar" class="btn btn-primario ancho" type="submit" disabled>Solicitar cotización</button>
        <p class="resumen-nota">Te enviaremos el detalle a tu correo y podrás seguir el estado en "Mis cotizaciones". El valor definitivo lo confirma nuestro equipo.</p>
      </aside>
    </div>

    {{-- Servicios activos con sus materiales: los usa cotizar.js para calcular en vivo --}}
    @php
    $datosCotizacion = ['servicios' => $servicios, 'preseleccion' => $preseleccion, 'maxMetros' => $maxMetros, 'previas' => old('lineas', [])];
    @endphp
    <script id="datos-cotizacion" type="application/json">@json($datosCotizacion)</script>
  </form>
@endif
@endsection

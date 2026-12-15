<?php

namespace App\Http\Controllers;

use App\Http\Requests\CotizacionRequest;
use App\Http\Resources\ServicioResource;
use App\Mail\CotizacionRecibida;
use App\Models\Cotizacion;
use App\Models\Servicio;
use App\Services\GeneradorPdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class CotizacionController extends Controller
{
    // GET /cotizar?servicio=ID -> formulario de cotizacion (el servicio del enlace viene preseleccionado)
    public function crear(Request $request)
    {
        $servicios = Servicio::with('materiales')
            ->where('estado', 'activo')
            ->orderBy('id_servicio')
            ->get();

        return view('cotizacion.crear', [
            // Se entrega como arreglo plano; la vista lo deja en un <script type="application/json"> para cotizar.js
            'servicios' => ServicioResource::collection($servicios)->resolve(),
            'preseleccion' => (int) $request->query('servicio'),
            'maxMetros' => Cotizacion::MAX_METROS,
        ]);
    }

    // POST /cotizar -> crea la cotizacion con todos sus renglones
    public function guardar(CotizacionRequest $request): RedirectResponse
    {
        $lineas = $request->validated('lineas');

        // Los precios SIEMPRE se leen de la base de datos: lo que diga el navegador no se usa.
        $servicios = Servicio::with('materiales')
            ->whereIn('id_servicio', collect($lineas)->pluck('id_servicio')->unique()->all())
            ->where('estado', 'activo')
            ->get()
            ->keyBy('id_servicio');

        $detalles = [];
        $errores = [];
        $total = 0.0;

        foreach ($lineas as $clave => $linea) {
            $servicio = $servicios->get((int) $linea['id_servicio']);
            if (! $servicio) {
                $errores['lineas.' . $clave . '.id_servicio'] = 'Uno de los servicios ya no está disponible.';
                continue;
            }

            // Si el servicio tiene materiales, hay que elegir uno de ESE servicio.
            $material = null;
            if ($servicio->materiales->isNotEmpty()) {
                $material = $servicio->materiales->firstWhere('id_servicio_material', (int) ($linea['id_material'] ?? 0));
                if (! $material) {
                    $errores['lineas.' . $clave . '.id_material'] = 'Elige un material para "' . $servicio->nombre . '".';
                    continue;
                }
            }

            $metros = round((float) $linea['metros'], 2);

            // Cantidad de material: si se cobra por m² son los mismos m² del servicio;
            // si se cobra por ml, el cliente tuvo que escribir cuantos metros lineales necesita.
            $cantidadMaterial = null;
            if ($material) {
                if ($material->unidad === 'ml') {
                    $metrosLineales = $linea['metros_lineales'] ?? null;
                    if ($metrosLineales === null || $metrosLineales === '') {
                        $errores['lineas.' . $clave . '.metros_lineales'] = 'Escribe los metros lineales (ml) de "' . $material->nombre . '".';
                        continue;
                    }
                    $cantidadMaterial = round((float) $metrosLineales, 2);
                } else {
                    $cantidadMaterial = $metros;
                }
            }

            $precioServicio = (float) $servicio->precio_m2;
            $precioMaterial = $material ? (float) $material->precio : 0.0;

            // Valor del renglon = m² x valor del servicio por m²  +  cantidad de material x valor del material por su unidad
            $subtotal = round($metros * $precioServicio + ($cantidadMaterial ?? 0) * $precioMaterial, 2);
            $total += $subtotal;

            $detalles[] = [
                'id_servicio' => $servicio->id_servicio,
                'id_servicio_material' => $material?->id_servicio_material,
                'material' => $material?->nombre,
                'unidad_material' => $material?->unidad,
                'metros' => $metros,
                'cantidad_material' => $cantidadMaterial,
                'precio_servicio_m2' => $precioServicio,
                'precio_material' => $precioMaterial,
                'subtotal' => $subtotal,
            ];
        }

        if ($errores) {
            return back()->withInput()->withErrors($errores);
        }

        $total = round($total, 2);
        if ($total > Cotizacion::MAX_TOTAL) { // limite de las columnas decimal(16,2)
            return back()->withInput()->withErrors(['lineas' => 'El total supera el valor máximo permitido. Reduce los metros o divide la cotización.']);
        }

        $usuario = $request->user();

        // Cotizacion + renglones: o se guardan los dos o no se guarda nada.
        $cotizacion = DB::transaction(function () use ($usuario, $detalles, $total) {
            $cotizacion = Cotizacion::create([
                'total_estimado' => number_format($total, 2, '.', ''),
                'estado' => 'pendiente',
                'correo_enviado' => false,
                'id_u' => $usuario->id_u,
            ]);
            $cotizacion->detalles()->createMany($detalles);

            return $cotizacion;
        });

        // El correo es un extra: si falla, la cotizacion ya quedo guardada.
        try {
            Mail::to($usuario->correo)->send(new CotizacionRecibida($cotizacion->load('detalles.servicio', 'usuario')));
            $cotizacion->update(['correo_enviado' => true]);
            $aviso = 'Recibimos tu cotización y te enviamos el detalle a tu correo.';
        } catch (\Throwable $error) {
            report($error);
            $aviso = 'Recibimos tu cotización. No pudimos enviar el correo de confirmación, pero puedes verla aquí.';
        }

        return redirect()->route('cotizacion.mostrar', $cotizacion)->with('exito', $aviso);
    }

    // GET /mis-cotizaciones
    public function index(Request $request)
    {
        $cotizaciones = $request->user()->cotizaciones()
            ->withCount('detalles')
            ->orderByDesc('id_cotizacion')
            ->paginate(10);

        return view('cotizacion.index', compact('cotizaciones'));
    }

    // GET /mis-cotizaciones/{cotizacion}
    public function mostrar(Request $request, Cotizacion $cotizacion)
    {
        $this->soloDueno($request, $cotizacion);

        return view('cotizacion.mostrar', ['cotizacion' => $cotizacion->load('detalles.servicio')]);
    }

    // GET /mis-cotizaciones/{cotizacion}/pdf (descarga el PDF de una cotizacion propia)
    public function pdf(Request $request, Cotizacion $cotizacion)
    {
        $this->soloDueno($request, $cotizacion);

        $cotizacion->load('usuario', 'detalles.servicio');
        $contenido = GeneradorPdf::desdeVista('pdf.cotizacion', ['cotizacion' => $cotizacion]);

        return GeneradorPdf::descarga($contenido, 'cotizacion-' . $cotizacion->id_cotizacion . '.pdf');
    }

    // POST /mis-cotizaciones/{cotizacion}/cancelar (solo si sigue pendiente)
    public function cancelar(Request $request, Cotizacion $cotizacion): RedirectResponse
    {
        $this->soloDueno($request, $cotizacion);

        if ($cotizacion->estado !== 'pendiente') {
            return back()->with('error', 'Solo se pueden cancelar las cotizaciones pendientes.');
        }

        $cotizacion->update(['estado' => 'cancelada']);

        return back()->with('exito', 'Tu cotización fue cancelada.');
    }

    /** Un cliente solo puede ver sus propias cotizaciones (si no, se responde 404 como si no existiera). */
    private function soloDueno(Request $request, Cotizacion $cotizacion): void
    {
        abort_unless((int) $cotizacion->id_u === (int) $request->user()->id_u, 404);
    }
}

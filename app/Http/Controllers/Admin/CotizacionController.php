<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cotizacion;
use App\Models\Servicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CotizacionController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim((string) $request->query('q'));   // texto a buscar (una sola caja)
        $estado = (string) $request->query('estado', '');

        // Los comodines % y _ que escriba el usuario se buscan como texto normal.
        $como = fn (string $texto) => '%' . addcslashes($texto, '\\%_') . '%';

        // Cotizaciones que cumplen los filtros (sin paginar ni cargar relaciones: sirve para el listado y para contar)
        $filtradas = Cotizacion::query()
            ->when(array_key_exists($estado, Cotizacion::ESTADOS), fn ($q) => $q->where('estado', $estado))
            // Una cotizacion coincide si el texto aparece en CUALQUIERA de estos datos:
            ->when($buscar !== '', function ($q) use ($buscar, $como) {
                $patron = $como($buscar);
                $numero = ltrim($buscar, '#');   // permite escribir "12" o "#12" para buscar la cotizacion N.º 12

                $q->where(function ($q) use ($patron, $numero) {
                    $q->whereHas('usuario', fn ($u) => $u                                   // nombre o correo del cotizante
                            ->where('nombre', 'like', $patron)
                            ->orWhere('correo', 'like', $patron))
                        ->orWhereHas('detalles.servicio', fn ($s) => $s->where('nombre', 'like', $patron))  // nombre de algun servicio cotizado
                        ->orWhereHas('detalles', fn ($d) => $d->where('material', 'like', $patron));        // nombre de algun material cotizado

                    if (ctype_digit($numero)) {
                        $q->orWhere('id_cotizacion', (int) $numero);                        // numero de la cotizacion
                    }
                });
            });

        $cotizaciones = (clone $filtradas)
            ->with('usuario', 'detalles.servicio')
            ->withCount('detalles')
            ->orderByDesc('id_cotizacion')
            ->paginate(10)
            ->withQueryString();

        // Cuantas personas distintas hay detras de esas cotizaciones (una persona puede haber cotizado varias veces)
        $cotizantes = (clone $filtradas)->distinct()->count('id_u');

        // Nombres de todos los servicios, para sugerirlos mientras se escribe en el buscador
        $servicios = Servicio::orderBy('nombre')->pluck('nombre');

        return view('admin.cotizaciones.index', compact('cotizaciones', 'cotizantes', 'servicios', 'buscar', 'estado'));
    }

    public function show(Cotizacion $cotizacion)
    {
        return view('admin.cotizaciones.show', ['cotizacion' => $cotizacion->load('usuario', 'detalles.servicio')]);
    }

    public function estado(Request $request, Cotizacion $cotizacion): RedirectResponse
    {
        $datos = $request->validate([
            'estado' => ['required', Rule::in(array_keys(Cotizacion::ESTADOS))],
        ], [
            'estado.required' => 'Elige un estado.',
            'estado.in' => 'El estado elegido no es válido.',
        ]);

        $cotizacion->update($datos);

        return back()->with('exito', 'Estado actualizado a "' . $cotizacion->estado_etiqueta . '".');
    }
}

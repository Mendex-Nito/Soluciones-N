<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cotizacion;
use App\Models\Servicio;
use App\Services\GeneradorPdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CotizacionController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim((string) $request->query('q'));   // texto a buscar (una sola caja)
        $estado = (string) $request->query('estado', '');

        // Cotizaciones que cumplen los filtros (sin paginar ni cargar relaciones: sirve para el listado y para contar)
        $filtradas = Cotizacion::filtrar($buscar, $estado);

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

    // GET /admin/cotizaciones/{cotizacion}/pdf
    public function pdf(Cotizacion $cotizacion)
    {
        $cotizacion->load('usuario', 'detalles.servicio');
        $contenido = GeneradorPdf::desdeVista('pdf.cotizacion', ['cotizacion' => $cotizacion]);

        return GeneradorPdf::descarga($contenido, 'cotizacion-' . $cotizacion->id_cotizacion . '.pdf');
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

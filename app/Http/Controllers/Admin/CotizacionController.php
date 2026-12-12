<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cotizacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CotizacionController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim((string) $request->query('q'));
        $estado = (string) $request->query('estado', '');

        $cotizaciones = Cotizacion::query()
            ->with('usuario')
            ->withCount('detalles')
            ->when(array_key_exists($estado, Cotizacion::ESTADOS), fn ($q) => $q->where('estado', $estado))
            ->when($buscar !== '', fn ($q) => $q->whereHas('usuario', fn ($u) => $u
                ->where('nombre', 'like', '%' . $buscar . '%')
                ->orWhere('correo', 'like', '%' . $buscar . '%')))
            ->orderByDesc('id_cotizacion')
            ->paginate(10)
            ->withQueryString();

        return view('admin.cotizaciones.index', compact('cotizaciones', 'buscar', 'estado'));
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

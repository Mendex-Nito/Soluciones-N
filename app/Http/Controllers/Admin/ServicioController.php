<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServicioRequest;
use App\Models\Servicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServicioController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim((string) $request->query('q'));

        $servicios = Servicio::query()
            ->when($buscar !== '', fn ($consulta) => $consulta->where('nombre', 'like', '%' . $buscar . '%'))
            ->withCount('cotizaciones')
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('admin.servicios.index', compact('servicios', 'buscar'));
    }

    public function create()
    {
        $servicio = new Servicio(['estado' => 'activo']);

        return view('admin.servicios.create', compact('servicio'));
    }

    public function store(ServicioRequest $request): RedirectResponse
    {
        $datos = $request->safe()->except('imagen');

        if ($request->hasFile('imagen')) {
            $datos['imagen'] = Servicio::subirImagen($request->file('imagen'));
        }

        Servicio::create($datos);

        return redirect()->route('admin.servicios.index')->with('exito', 'Servicio creado correctamente.');
    }

    public function edit(Servicio $servicio)
    {
        return view('admin.servicios.edit', compact('servicio'));
    }

    public function update(ServicioRequest $request, Servicio $servicio): RedirectResponse
    {
        $datos = $request->safe()->except('imagen');
        $fotoAnterior = $servicio->imagen;

        if ($request->hasFile('imagen')) {
            $datos['imagen'] = Servicio::subirImagen($request->file('imagen'));
        }

        $servicio->update($datos);

        // Si se subio una foto nueva, la anterior ya no sirve: se borra del disco.
        if (isset($datos['imagen']) && $fotoAnterior) {
            Storage::disk('public')->delete($fotoAnterior);
        }

        return redirect()->route('admin.servicios.index')->with('exito', 'Servicio actualizado correctamente.');
    }

    public function destroy(Servicio $servicio): RedirectResponse
    {
        // Un servicio usado en cotizaciones no se borra: se desactiva para conservar el historial.
        if ($servicio->cotizaciones()->exists()) {
            return back()->with('error', 'No se puede eliminar "' . $servicio->nombre . '" porque ya está en cotizaciones. Cámbialo a inactivo.');
        }

        $servicio->delete();
        $servicio->eliminarImagen();

        return redirect()->route('admin.servicios.index')->with('exito', 'Servicio eliminado.');
    }
}

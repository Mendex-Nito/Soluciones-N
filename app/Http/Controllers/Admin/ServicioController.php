<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServicioRequest;
use App\Models\Servicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ServicioController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim((string) $request->query('q'));

        $servicios = Servicio::query()
            ->when($buscar !== '', fn ($consulta) => $consulta->where('nombre', 'like', '%' . $buscar . '%'))
            ->withCount(['materiales', 'detalles'])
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
        $datos = $request->safe()->except(['imagen', 'materiales']);

        if ($request->hasFile('imagen')) {
            $datos['imagen'] = Servicio::subirImagen($request->file('imagen'));
        }

        // Servicio + materiales: o se guarda todo o no se guarda nada.
        DB::transaction(function () use ($request, $datos) {
            $servicio = Servicio::create($datos);
            $servicio->sincronizarMateriales($request->validated('materiales', []));
        });

        return redirect()->route('admin.servicios.index')->with('exito', 'Servicio creado correctamente.');
    }

    public function edit(Servicio $servicio)
    {
        $servicio->load('materiales');

        return view('admin.servicios.edit', compact('servicio'));
    }

    public function update(ServicioRequest $request, Servicio $servicio): RedirectResponse
    {
        $datos = $request->safe()->except(['imagen', 'materiales']);
        $fotoAnterior = $servicio->imagen;

        if ($request->hasFile('imagen')) {
            $datos['imagen'] = Servicio::subirImagen($request->file('imagen'));
        }

        DB::transaction(function () use ($request, $servicio, $datos) {
            $servicio->update($datos);
            // El formulario siempre envia la lista; si la dejaron vacia, se quitan todos los materiales.
            $servicio->sincronizarMateriales($request->validated('materiales', []));
        });

        // Si se subio una foto nueva, la anterior ya no sirve: se borra del disco.
        if (isset($datos['imagen']) && $fotoAnterior) {
            Storage::disk('public')->delete($fotoAnterior);
        }

        return redirect()->route('admin.servicios.index')->with('exito', 'Servicio actualizado correctamente.');
    }

    public function destroy(Servicio $servicio): RedirectResponse
    {
        // Un servicio usado en cotizaciones no se borra: se desactiva para conservar el historial.
        if ($servicio->detalles()->exists()) {
            return back()->with('error', 'No se puede eliminar "' . $servicio->nombre . '" porque ya está en cotizaciones. Cámbialo a inactivo.');
        }

        $servicio->delete(); // sus materiales se borran solos (ON DELETE CASCADE)
        $servicio->eliminarImagen();

        return redirect()->route('admin.servicios.index')->with('exito', 'Servicio eliminado.');
    }
}

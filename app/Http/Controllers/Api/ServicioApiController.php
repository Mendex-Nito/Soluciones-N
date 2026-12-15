<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServicioRequest;
use App\Http\Resources\ServicioResource;
use App\Models\Servicio;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ServicioApiController extends Controller
{
    // GET /api/servicios?q=texto&page=2
    public function index(Request $request): AnonymousResourceCollection
    {
        $consulta = Servicio::query()->with('materiales')->orderBy('nombre');

        // Los clientes solo ven servicios activos; el administrador ve todos.
        if (! $request->user()->tieneRol('administrador')) {
            $consulta->where('estado', 'activo');
        }

        if ($buscar = trim((string) $request->query('q'))) {
            $consulta->where('nombre', 'like', '%' . $buscar . '%');
        }

        return ServicioResource::collection($consulta->paginate(10)->withQueryString());
    }

    // GET /api/servicios/{servicio}
    public function show(Request $request, Servicio $servicio): ServicioResource
    {
        abort_if(
            $servicio->estado !== 'activo' && ! $request->user()->tieneRol('administrador'),
            404
        );

        return new ServicioResource($servicio->load('materiales'));
    }

    // POST /api/servicios  (solo administrador)
    // Foto opcional ("imagen", multipart) y materiales opcionales: "materiales": [{"nombre":"Cerámica","unidad":"m2","precio":60000}] (unidad: m2 o ml; si falta, m2)
    public function store(ServicioRequest $request): JsonResponse
    {
        $datos = $request->safe()->except(['imagen', 'materiales']);

        if ($request->hasFile('imagen')) {
            $datos['imagen'] = Servicio::subirImagen($request->file('imagen'));
        }

        $servicio = DB::transaction(function () use ($request, $datos) {
            $servicio = Servicio::create($datos);
            $servicio->sincronizarMateriales($request->validated('materiales', []));

            return $servicio;
        });

        return (new ServicioResource($servicio->load('materiales')))->response()->setStatusCode(201); // 201 Created
    }

    // PUT /api/servicios/{servicio}  (solo administrador)
    // Para cambiar la foto por multipart, enviar POST con el campo _method=PUT (PHP no lee multipart en PUT).
    public function update(ServicioRequest $request, Servicio $servicio): ServicioResource
    {
        $datos = $request->safe()->except(['imagen', 'materiales']);
        $fotoAnterior = $servicio->imagen;

        if ($request->hasFile('imagen')) {
            $datos['imagen'] = Servicio::subirImagen($request->file('imagen'));
        }

        DB::transaction(function () use ($request, $servicio, $datos) {
            $servicio->update($datos);

            // Solo se tocan los materiales si el JSON trae la clave "materiales" (puede ir vacia para quitarlos todos).
            if ($request->has('materiales')) {
                $servicio->sincronizarMateriales($request->validated('materiales', []));
            }
        });

        if (isset($datos['imagen']) && $fotoAnterior) {
            Storage::disk('public')->delete($fotoAnterior);
        }

        return new ServicioResource($servicio->load('materiales'));
    }

    // DELETE /api/servicios/{servicio}  (solo administrador)
    public function destroy(Servicio $servicio): JsonResponse|Response
    {
        if ($servicio->detalles()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar: el servicio está en cotizaciones. Cámbialo a inactivo.',
            ], 409); // 409 Conflict
        }

        $servicio->delete();
        $servicio->eliminarImagen();

        return response()->noContent(); // 204 sin cuerpo
    }
}

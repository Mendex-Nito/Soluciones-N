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

class ServicioApiController extends Controller
{
    // GET /api/servicios?q=texto&page=2
    public function index(Request $request): AnonymousResourceCollection
    {
        $consulta = Servicio::query()->orderBy('nombre');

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

        return new ServicioResource($servicio);
    }

    // POST /api/servicios  (solo administrador)
    public function store(ServicioRequest $request): JsonResponse
    {
        $servicio = Servicio::create($request->validated());

        return (new ServicioResource($servicio))->response()->setStatusCode(201); // 201 Created
    }

    // PUT /api/servicios/{servicio}  (solo administrador)
    public function update(ServicioRequest $request, Servicio $servicio): ServicioResource
    {
        $servicio->update($request->validated());

        return new ServicioResource($servicio);
    }

    // DELETE /api/servicios/{servicio}  (solo administrador)
    public function destroy(Servicio $servicio): JsonResponse|Response
    {
        if ($servicio->cotizaciones()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar: el servicio está en cotizaciones. Cámbialo a inactivo.',
            ], 409); // 409 Conflict
        }

        $servicio->delete();

        return response()->noContent(); // 204 sin cuerpo
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Resources\ServicioResource;
use App\Models\Servicio;

class InicioController extends Controller
{
    public function mostrar()
    {
        // Solo los servicios ACTIVOS se muestran en el carrusel, en el orden en que se crearon.
        $servicios = Servicio::where('estado', 'activo')->orderBy('id_servicio')->get();

        return view('inicio', [
            // Se entrega como arreglo plano; la vista lo deja en un <script type="application/json">.
            'servicios' => ServicioResource::collection($servicios)->resolve(),
        ]);
    }
}

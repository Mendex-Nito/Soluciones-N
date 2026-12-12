<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Define EXACTAMENTE que campos de un servicio salen en el JSON
 * (lo usan la API y tambien la pagina de inicio).
 */
class ServicioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id_servicio' => $this->id_servicio,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'precio_base' => (float) $this->precio_base,
            'imagen' => $this->imagen_url,
            'estado' => $this->estado,
        ];
    }
}

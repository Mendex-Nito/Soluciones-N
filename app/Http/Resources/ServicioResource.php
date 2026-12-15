<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Define EXACTAMENTE que campos de un servicio salen en el JSON
 * (lo usan la API, la pagina de inicio y la pagina de cotizar).
 */
class ServicioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id_servicio' => $this->id_servicio,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'precio_m2' => (float) $this->precio_m2,
            'imagen' => $this->imagen_url,
            'estado' => $this->estado,
            // Solo sale cuando los materiales fueron cargados con ->with('materiales')
            'materiales' => $this->whenLoaded('materiales', fn () => $this->materiales
                ->sortBy('nombre')
                ->map(fn ($m) => [
                    'id_servicio_material' => $m->id_servicio_material,
                    'nombre' => $m->nombre,
                    'unidad' => $m->unidad,            // 'm2' o 'ml'
                    'precio' => (float) $m->precio,    // valor por UNA unidad (por m² o por ml)
                ])
                ->values()),
        ];
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UsuarioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id_u' => $this->id_u,
            'nombre' => $this->nombre,
            'correo' => $this->correo,
            'telefono' => $this->telefono,
            'fecha_registro' => $this->fecha_registro?->toDateString(),
            'roles' => $this->roles->pluck('tipo_de_rol'),
            // la contraseña nunca se incluye
        ];
    }
}

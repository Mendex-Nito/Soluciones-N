<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServicioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // el acceso ya lo controlan los middleware auth y rol:administrador
    }

    public function rules(): array
    {
        // Al editar, el propio servicio no cuenta como "nombre repetido".
        $actual = $this->route('servicio');

        return [
            'nombre' => [
                'required', 'string', 'max:100',
                Rule::unique('servicio', 'nombre')->ignore($actual?->id_servicio, 'id_servicio'),
            ],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'precio_base' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'estado' => ['required', Rule::in(['activo', 'inactivo'])],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe el nombre del servicio.',
            'nombre.max' => 'El nombre no puede pasar de 100 caracteres.',
            'nombre.unique' => 'Ya existe un servicio con ese nombre.',
            'descripcion.max' => 'La descripción no puede pasar de 2000 caracteres.',
            'precio_base.required' => 'Escribe el precio base.',
            'precio_base.numeric' => 'El precio debe ser un número.',
            'precio_base.min' => 'El precio no puede ser negativo.',
            'precio_base.max' => 'El precio es demasiado alto.',
            'estado.required' => 'Elige un estado.',
            'estado.in' => 'El estado debe ser activo o inactivo.',
        ];
    }
}

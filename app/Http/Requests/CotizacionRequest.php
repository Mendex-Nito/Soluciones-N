<?php

namespace App\Http\Requests;

use App\Models\Cotizacion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CotizacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // la ruta ya exige sesion iniciada (middleware auth)
    }

    public function rules(): array
    {
        return [
            // lineas[N] = un renglon: servicio + material (si el servicio tiene) + metros cuadrados
            // + metros lineales (solo si el material elegido se cobra por ml; eso lo revisa el controlador)
            'lineas' => ['required', 'array', 'min:1', 'max:20'],
            'lineas.*.id_servicio' => [
                'required', 'integer',
                Rule::exists('servicio', 'id_servicio')->where('estado', 'activo'),
            ],
            'lineas.*.id_material' => ['nullable', 'integer'],
            'lineas.*.metros' => ['required', 'numeric', 'decimal:0,2', 'min:0.1', 'max:' . Cotizacion::MAX_METROS],
            'lineas.*.metros_lineales' => ['nullable', 'numeric', 'decimal:0,2', 'min:0.1', 'max:' . Cotizacion::MAX_METROS],
        ];
    }

    public function messages(): array
    {
        $maximo = number_format(Cotizacion::MAX_METROS, 0, ',', '.'); // "1.000.000"

        return [
            'lineas.required' => 'Agrega al menos un servicio a la cotización.',
            'lineas.min' => 'Agrega al menos un servicio a la cotización.',
            'lineas.max' => 'Una cotización puede tener máximo 20 servicios.',
            'lineas.*.id_servicio.required' => 'Elige el servicio de cada renglón.',
            'lineas.*.id_servicio.exists' => 'Uno de los servicios ya no está disponible.',
            'lineas.*.metros.required' => 'Escribe los metros cuadrados de cada servicio.',
            'lineas.*.metros.numeric' => 'Los metros cuadrados deben ser un número.',
            'lineas.*.metros.decimal' => 'Los metros cuadrados admiten máximo 2 decimales.',
            'lineas.*.metros.min' => 'Los metros cuadrados deben ser al menos 0,1.',
            'lineas.*.metros.max' => 'Los metros cuadrados no pueden pasar de ' . $maximo . ' por servicio.',
            'lineas.*.metros_lineales.numeric' => 'Los metros lineales deben ser un número.',
            'lineas.*.metros_lineales.decimal' => 'Los metros lineales admiten máximo 2 decimales.',
            'lineas.*.metros_lineales.min' => 'Los metros lineales deben ser al menos 0,1.',
            'lineas.*.metros_lineales.max' => 'Los metros lineales no pueden pasar de ' . $maximo . ' por material.',
        ];
    }
}

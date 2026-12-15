<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/**
 * Un renglon de la cotizacion (tabla cotizacion_servicio).
 *   subtotal = metros x precio_servicio_m2 + cantidad_material x precio_material
 * Si el material se cobra por m², cantidad_material es igual a "metros".
 * Si se cobra por ml, el cliente escribio aparte cuantos ml necesita.
 */
class DetalleCotizacion extends Model
{
    protected $table = 'cotizacion_servicio';
    protected $primaryKey = 'id_detalle';
    public $timestamps = false;

    protected $fillable = [
        'id_servicio', 'id_servicio_material', 'material', 'unidad_material',
        'metros', 'cantidad_material', 'precio_servicio_m2', 'precio_material', 'subtotal',
    ];

    protected $casts = [
        'metros' => 'decimal:2',
        'cantidad_material' => 'decimal:2',
        'precio_servicio_m2' => 'decimal:2',
        'precio_material' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    /** Medidas del renglon para mostrar: "45 m²" o, si el material va por ml, "45 m² · 20 ml". */
    protected function medidas(): Attribute
    {
        return Attribute::get(function () {
            $texto = self::cantidad($this->metros) . ' m²';
            if ($this->unidad_material === 'ml' && $this->cantidad_material !== null) {
                $texto .= ' · ' . self::cantidad($this->cantidad_material) . ' ml';
            }

            return $texto;
        });
    }

    /** Valores unitarios usados en el renglon, uno por linea: "Servicio $60.000 por m²", "Material $35.000 por ml". */
    public function lineasValor(): array
    {
        $lineas = ['Servicio $' . number_format((float) $this->precio_servicio_m2, 0, ',', '.') . ' por m²'];

        if ($this->material) {
            $unidad = ServicioMaterial::UNIDADES[$this->unidad_material] ?? 'm²';
            $lineas[] = 'Material $' . number_format((float) $this->precio_material, 0, ',', '.') . ' por ' . $unidad;
        }

        return $lineas;
    }

    /** Cantidad con coma decimal y sin ceros sobrantes: 45 -> "45", 12.5 -> "12,5", 1000000 -> "1.000.000". */
    private static function cantidad($valor): string
    {
        return rtrim(rtrim(number_format((float) $valor, 2, ',', '.'), '0'), ',');
    }

    public function cotizacion()
    {
        return $this->belongsTo(Cotizacion::class, 'id_cotizacion', 'id_cotizacion');
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'id_servicio', 'id_servicio');
    }
}

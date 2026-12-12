<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/** Un renglon de la cotizacion (tabla cotizacion_servicio). */
class DetalleCotizacion extends Model
{
    protected $table = 'cotizacion_servicio';
    protected $primaryKey = 'id_detalle';
    public $timestamps = false;

    protected $fillable = [
        'id_servicio', 'id_servicio_material', 'material',
        'metros', 'precio_servicio_m2', 'precio_material_m2', 'subtotal',
    ];

    protected $casts = [
        'metros' => 'decimal:2',
        'precio_servicio_m2' => 'decimal:2',
        'precio_material_m2' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    /** Valor por m² del renglon: servicio + material. */
    protected function precioM2(): Attribute
    {
        return Attribute::get(fn () => (float) $this->precio_servicio_m2 + (float) $this->precio_material_m2);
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

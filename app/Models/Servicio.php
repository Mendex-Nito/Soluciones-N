<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    protected $table = 'servicio';
    protected $primaryKey = 'id_servicio';
    public $timestamps = false;

    protected $fillable = ['nombre', 'descripcion', 'precio_base', 'estado'];

    protected $casts = ['precio_base' => 'decimal:2'];

    public function cotizaciones()
    {
        return $this->belongsToMany(Cotizacion::class, 'cotizacion_servicio', 'id_servicio', 'id_cotizacion')
            ->withPivot('cantidad', 'precio_unitario', 'subtotal');
    }
}

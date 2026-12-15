<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class ServicioMaterial extends Model
{
    /** Unidades en que se puede cobrar un material: clave guardada en la BD => texto que se muestra. */
    public const UNIDADES = [
        'm2' => 'm²',   // metro cuadrado
        'ml' => 'ml',   // metro lineal
    ];

    protected $table = 'servicio_material';
    protected $primaryKey = 'id_servicio_material';
    public $timestamps = false;

    protected $fillable = ['nombre', 'unidad', 'precio'];

    // "precio" es el valor por UNA unidad: por m² o por ml segun la columna "unidad".
    protected $casts = ['precio' => 'decimal:2'];

    /** Texto de la unidad: $material->unidad_etiqueta => "m²" o "ml". */
    protected function unidadEtiqueta(): Attribute
    {
        return Attribute::get(fn () => self::UNIDADES[$this->unidad] ?? 'm²');
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'id_servicio', 'id_servicio');
    }
}

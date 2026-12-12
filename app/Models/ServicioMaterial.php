<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicioMaterial extends Model
{
    protected $table = 'servicio_material';
    protected $primaryKey = 'id_servicio_material';
    public $timestamps = false;

    protected $fillable = ['nombre', 'precio_m2'];

    protected $casts = ['precio_m2' => 'decimal:2'];

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'id_servicio', 'id_servicio');
    }
}

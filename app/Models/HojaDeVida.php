<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HojaDeVida extends Model
{
    protected $table = 'hoja_de_vida';
    protected $primaryKey = 'id_cv';
    public $timestamps = false;

    protected $fillable = ['nombre_archivo', 'ruta_archivo', 'fecha_subida', 'tipo_archivo', 'id_postulacion'];

    protected $casts = ['fecha_subida' => 'date'];

    protected static function booted(): void
    {
        static::creating(fn ($m) => $m->fecha_subida ??= now()->toDateString());
    }

    public function postulacion()
    {
        return $this->belongsTo(Postulacion::class, 'id_postulacion', 'id_postulacion');
    }
}

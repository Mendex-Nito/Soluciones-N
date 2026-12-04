<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArchivoMultimedia extends Model
{
    protected $table = 'archivo_multimedia';
    protected $primaryKey = 'id_archivo';
    public $timestamps = false;

    protected $fillable = ['tipo_archivo', 'ruta_archivo', 'descripcion', 'id_publicacion'];

    public function publicacion()
    {
        return $this->belongsTo(Publicacion::class, 'id_publicacion', 'id_publicacion');
    }
}

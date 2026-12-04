<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notificacion extends Model
{
    protected $table = 'notificacion';
    protected $primaryKey = 'id_notificacion';
    public $timestamps = false;

    protected $fillable = ['titulo', 'mensaje', 'fecha', 'tipo_envio'];

    protected $casts = ['fecha' => 'datetime'];

    public function usuarios()
    {
        return $this->belongsToMany(Usuario::class, 'notificacion_usuario', 'id_notificacion', 'id_u')
            ->withPivot('Descripcion', 'leida');
    }
}

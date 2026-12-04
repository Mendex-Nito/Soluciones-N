<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditoriaUsuario extends Model
{
    protected $table = 'auditoria_usuario';
    protected $primaryKey = 'id_aud';
    public $timestamps = false;

    protected $fillable = ['id_u', 'campo', 'valor_anterior', 'valor_nuevo', 'fecha', 'usuario_bd'];

    protected $casts = ['fecha' => 'datetime'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_u', 'id_u');
    }
}

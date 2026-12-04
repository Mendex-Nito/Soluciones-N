<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Postulacion extends Model
{
    protected $table = 'postulacion';
    protected $primaryKey = 'id_postulacion';
    public $timestamps = false;

    protected $fillable = ['fecha_envio', 'estado', 'cargo_aplicado', 'observaciones', 'id_u'];

    protected $casts = ['fecha_envio' => 'date'];

    protected static function booted(): void
    {
        static::creating(fn ($m) => $m->fecha_envio ??= now()->toDateString());
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_u', 'id_u');
    }

    public function hojasDeVida()
    {
        return $this->hasMany(HojaDeVida::class, 'id_postulacion', 'id_postulacion');
    }
}

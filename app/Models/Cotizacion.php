<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cotizacion extends Model
{
    protected $table = 'cotizacion';
    protected $primaryKey = 'id_cotizacion';
    public $timestamps = false;

    protected $fillable = ['fecha', 'total_estimado', 'estado', 'correo_enviado', 'id_u'];

    protected $casts = ['fecha' => 'date', 'total_estimado' => 'decimal:2', 'correo_enviado' => 'boolean'];

    protected static function booted(): void
    {
        static::creating(fn ($m) => $m->fecha ??= now()->toDateString());
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_u', 'id_u');
    }

    public function servicios()
    {
        return $this->belongsToMany(Servicio::class, 'cotizacion_servicio', 'id_cotizacion', 'id_servicio')
            ->withPivot('cantidad', 'precio_unitario', 'subtotal');
    }
}

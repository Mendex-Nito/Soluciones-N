<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Cotizacion extends Model
{
    /** Estados posibles: clave guardada en la BD => texto que se muestra. */
    public const ESTADOS = [
        'pendiente' => 'Pendiente',
        'revision' => 'En revisión',
        'aprobada' => 'Aprobada',
        'rechazada' => 'Rechazada',
        'cancelada' => 'Cancelada',
    ];

    /** Maximo de m² (o de ml) por renglon: 1.000.000. Lo usan la validacion y cotizar.js. */
    public const MAX_METROS = 1000000;

    /** Mayor total que cabe en las columnas decimal(16,2) (total_estimado y subtotal). */
    public const MAX_TOTAL = 99999999999999.99;

    protected $table = 'cotizacion';
    protected $primaryKey = 'id_cotizacion';
    public $timestamps = false;

    protected $fillable = ['fecha', 'total_estimado', 'estado', 'correo_enviado', 'id_u'];

    protected $casts = [
        'fecha' => 'date',
        'total_estimado' => 'decimal:2',
        'correo_enviado' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(fn ($m) => $m->fecha ??= now()->toDateString());
    }

    /** Texto legible del estado: $cotizacion->estado_etiqueta */
    protected function estadoEtiqueta(): Attribute
    {
        return Attribute::get(fn () => self::ESTADOS[$this->estado] ?? ucfirst((string) $this->estado));
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_u', 'id_u');
    }

    /** Renglones de la cotizacion (servicio + material + m²). */
    public function detalles()
    {
        return $this->hasMany(DetalleCotizacion::class, 'id_cotizacion', 'id_cotizacion');
    }
}

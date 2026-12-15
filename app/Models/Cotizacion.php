<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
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

    /**
     * Filtro de cotizaciones que comparten el historial del admin y los reportes.
     *  - $buscar: la cotizacion coincide si el texto aparece en el nombre/correo del cotizante,
     *    en el nombre de algun servicio o material cotizado, o es su numero ("12" o "#12").
     *  - $estado: una clave de ESTADOS (si no es valida, se ignora).
     *  - $desde / $hasta: rango de la fecha de la cotizacion (inclusivo), formato Y-m-d.
     */
    public function scopeFiltrar(Builder $consulta, ?string $buscar = null, ?string $estado = null, ?string $desde = null, ?string $hasta = null): Builder
    {
        $buscar = trim((string) $buscar);

        // Los comodines % y _ que escriba el usuario se buscan como texto normal.
        $como = fn (string $texto) => '%' . addcslashes($texto, '\\%_') . '%';

        return $consulta
            ->when(array_key_exists((string) $estado, self::ESTADOS), fn ($q) => $q->where('estado', $estado))
            ->when($desde, fn ($q) => $q->whereDate('fecha', '>=', $desde))
            ->when($hasta, fn ($q) => $q->whereDate('fecha', '<=', $hasta))
            ->when($buscar !== '', function ($q) use ($buscar, $como) {
                $patron = $como($buscar);
                $numero = ltrim($buscar, '#');   // permite escribir "12" o "#12" para buscar la cotizacion N.º 12

                $q->where(function ($q) use ($patron, $numero) {
                    $q->whereHas('usuario', fn ($u) => $u                                   // nombre o correo del cotizante
                            ->where('nombre', 'like', $patron)
                            ->orWhere('correo', 'like', $patron))
                        ->orWhereHas('detalles.servicio', fn ($s) => $s->where('nombre', 'like', $patron))  // nombre de algun servicio cotizado
                        ->orWhereHas('detalles', fn ($d) => $d->where('material', 'like', $patron));        // nombre de algun material cotizado

                    if (ctype_digit($numero)) {
                        $q->orWhere('id_cotizacion', (int) $numero);                        // numero de la cotizacion
                    }
                });
            });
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

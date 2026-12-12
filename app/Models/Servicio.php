<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class Servicio extends Model
{
    protected $table = 'servicio';
    protected $primaryKey = 'id_servicio';
    public $timestamps = false;

    protected $fillable = ['nombre', 'descripcion', 'precio_base', 'estado', 'imagen'];

    protected $casts = ['precio_base' => 'decimal:2'];

    /** URL publica de la foto ($servicio->imagen_url) o null si no tiene. */
    protected function imagenUrl(): Attribute
    {
        return Attribute::get(fn () => $this->imagen ? asset('storage/' . $this->imagen) : null);
    }

    /** Guarda la foto con un nombre aleatorio en storage/app/public/servicios y devuelve su ruta. */
    public static function subirImagen(UploadedFile $archivo): string
    {
        return $archivo->store('servicios', 'public');
    }

    /** Borra el archivo de la foto del disco (si tiene). */
    public function eliminarImagen(): void
    {
        if ($this->imagen) {
            Storage::disk('public')->delete($this->imagen);
        }
    }

    public function cotizaciones()
    {
        return $this->belongsToMany(Cotizacion::class, 'cotizacion_servicio', 'id_servicio', 'id_cotizacion')
            ->withPivot('cantidad', 'precio_unitario', 'subtotal');
    }
}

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

    protected $fillable = ['nombre', 'descripcion', 'precio_m2', 'estado', 'imagen'];

    protected $casts = ['precio_m2' => 'decimal:2'];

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

    /** Materiales que se pueden usar con este servicio (cada uno con su unidad y su valor por esa unidad). */
    public function materiales()
    {
        return $this->hasMany(ServicioMaterial::class, 'id_servicio', 'id_servicio');
    }

    /** Renglones de cotizacion en los que se uso este servicio. */
    public function detalles()
    {
        return $this->hasMany(DetalleCotizacion::class, 'id_servicio', 'id_servicio');
    }

    /**
     * Deja los materiales del servicio igual a la lista del formulario:
     * borra los que ya no estan, actualiza los que siguen y crea los nuevos.
     * Cada fila: ['id' => (opcional), 'nombre' => ..., 'unidad' => 'm2'|'ml' (si falta, 'm2'), 'precio' => ...]
     */
    public function sincronizarMateriales(array $filas): void
    {
        $existentes = $this->materiales()->pluck('id_servicio_material')->map(fn ($id) => (int) $id)->all();
        $enviados = collect($filas)->pluck('id')->filter()->map(fn ($id) => (int) $id)->all();
        $conservar = array_values(array_intersect($existentes, $enviados));

        // 1) Primero se borran los que el administrador quito (evita choques con el nombre unico)
        $this->materiales()->whereNotIn('id_servicio_material', $conservar)->delete();

        // 2) Luego se actualizan los que siguen y se crean los nuevos
        foreach ($filas as $fila) {
            $datos = [
                'nombre' => trim($fila['nombre']),
                'unidad' => $fila['unidad'] ?? 'm2',
                'precio' => $fila['precio'],
            ];
            $id = (int) ($fila['id'] ?? 0);

            if ($id && in_array($id, $conservar, true)) {
                $this->materiales()->where('id_servicio_material', $id)->update($datos);
            } else {
                $this->materiales()->create($datos);
            }
        }
    }
}

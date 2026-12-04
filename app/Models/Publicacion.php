<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Publicacion extends Model
{
    protected $table = 'publicacion';
    protected $primaryKey = 'id_publicacion';
    public $timestamps = false;

    protected $fillable = ['titulo', 'descripcion', 'fecha_publicacion', 'categoria', 'estado', 'id_u'];

    protected $casts = ['fecha_publicacion' => 'date'];

    protected static function booted(): void
    {
        static::creating(fn ($m) => $m->fecha_publicacion ??= now()->toDateString());
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_u', 'id_u');
    }

    public function archivos()
    {
        return $this->hasMany(ArchivoMultimedia::class, 'id_publicacion', 'id_publicacion');
    }
}

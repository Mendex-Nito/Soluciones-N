<?php

namespace App\Models;

use App\Observers\UsuarioObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

#[ObservedBy([UsuarioObserver::class])]
class Usuario extends Authenticatable
{
    use HasApiTokens; // permite crear y revocar tokens de la API: $usuario->createToken(...)

    protected $table = 'usuario';
    protected $primaryKey = 'id_u';
    public $timestamps = false;

    protected $fillable = ['nombre', 'correo', 'password', 'telefono', 'fecha_registro', 'estado'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'estado' => 'boolean',
            'fecha_registro' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::creating(fn ($m) => $m->fecha_registro ??= now()->toDateString());
    }

    public function roles()
    {
        return $this->belongsToMany(Rol::class, 'usuario_rol', 'id_u', 'id_rol')->withPivot('Descripcion');
    }

    public function tieneRol(string ...$roles): bool
    {
        return $this->roles()->whereIn('tipo_de_rol', $roles)->exists();
    }

    public function postulaciones()
    {
        return $this->hasMany(Postulacion::class, 'id_u', 'id_u');
    }

    public function publicaciones()
    {
        return $this->hasMany(Publicacion::class, 'id_u', 'id_u');
    }

    public function cotizaciones()
    {
        return $this->hasMany(Cotizacion::class, 'id_u', 'id_u');
    }

    public function notificaciones()
    {
        return $this->belongsToMany(Notificacion::class, 'notificacion_usuario', 'id_u', 'id_notificacion')
            ->withPivot('Descripcion', 'leida');
    }
}

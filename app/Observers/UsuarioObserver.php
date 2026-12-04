<?php

namespace App\Observers;

use App\Models\AuditoriaUsuario;
use App\Models\Usuario;
use Illuminate\Support\Facades\Auth;

class UsuarioObserver
{
    public function updated(Usuario $usuario): void
    {
        foreach (['nombre', 'correo', 'telefono', 'estado', 'password'] as $campo) {
            if (! $usuario->wasChanged($campo)) {
                continue;
            }

            $oculto = $campo === 'password';

            AuditoriaUsuario::create([
                'id_u' => $usuario->id_u,
                'campo' => $campo,
                'valor_anterior' => $oculto ? '[oculto]' : (string) $usuario->getOriginal($campo),
                'valor_nuevo' => $oculto ? '[oculto]' : (string) $usuario->getAttribute($campo),
                'usuario_bd' => Auth::user()?->correo ?? 'sistema',
            ]);
        }
    }

    public function deleted(Usuario $usuario): void
    {
        AuditoriaUsuario::create([
            'id_u' => $usuario->id_u,
            'campo' => 'cuenta',
            'valor_anterior' => $usuario->correo,
            'valor_nuevo' => 'eliminada',
            'usuario_bd' => Auth::user()?->correo ?? 'sistema',
        ]);
    }
}

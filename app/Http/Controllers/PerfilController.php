<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class PerfilController extends Controller
{
    // READ: muestra el perfil del usuario con sesion iniciada
    public function mostrar(Request $request)
    {
        return view('perfil', ['usuario' => $request->user()]);
    }

    // UPDATE: datos personales
    public function actualizar(Request $request): RedirectResponse
    {
        $usuario = $request->user();

        $request->merge([
            'correo' => mb_strtolower((string) $request->input('correo')),
            'telefono' => preg_replace('/[\s\-().]/', '', (string) $request->input('telefono')),
        ]);

        $datos = $request->validateWithBag('datos', [
            'nombre' => ['required', 'string', 'max:50'],
            'correo' => [
                'required', 'email:rfc', 'max:100',
                Rule::unique('usuario', 'correo')->ignore($usuario->id_u, 'id_u'),
            ],
            'telefono' => ['required', 'regex:/^\+?[0-9]{7,14}$/'],
        ], [
            'nombre.required' => 'Escribe tu nombre completo.',
            'nombre.max' => 'El nombre no puede pasar de 50 caracteres.',
            'correo.required' => 'Escribe tu correo electrónico.',
            'correo.email' => 'Escribe un correo válido.',
            'correo.unique' => 'Ya existe otra cuenta con ese correo.',
            'telefono.required' => 'Escribe tu teléfono.',
            'telefono.regex' => 'Escribe un teléfono válido (solo números, entre 7 y 14 dígitos).',
        ]);

        $usuario->update($datos); // el UsuarioObserver registra los cambios en auditoria_usuario

        return redirect()->route('perfil')
            ->with('tab', 'datos')
            ->with('exito', 'Tus datos se actualizaron correctamente.');
    }

    // UPDATE: cambio de contraseña (pide la actual)
    public function cambiarPassword(Request $request): RedirectResponse
    {
        $request->validateWithBag('clave', [
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required', 'confirmed', 'different:current_password',
                Password::min(8)->letters()->mixedCase()->numbers(),
            ],
        ], [
            'current_password.required' => 'Escribe tu contraseña actual.',
            'current_password.current_password' => 'La contraseña actual no es correcta.',
            'password.required' => 'Escribe la nueva contraseña.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.different' => 'La nueva contraseña debe ser distinta a la actual.',
            'password.min' => 'La contraseña debe tener mínimo 8 caracteres.',
            'password.letters' => 'La contraseña debe incluir letras.',
            'password.mixed' => 'La contraseña debe tener mayúsculas y minúsculas.',
            'password.numbers' => 'La contraseña debe incluir al menos un número.',
        ]);

        $request->user()->update(['password' => $request->input('password')]);
        $request->session()->regenerate();

        return redirect()->route('perfil')
            ->with('tab', 'seguridad')
            ->with('exito', 'Tu contraseña se cambió correctamente.');
    }

    // DELETE: elimina la cuenta propia (pide contraseña y confirmacion)
    public function eliminar(Request $request): RedirectResponse
    {
        $usuario = $request->user();

        $request->validateWithBag('eliminar', [
            'current_password' => ['required', 'current_password'],
            'confirmo' => ['accepted'],
        ], [
            'current_password.required' => 'Escribe tu contraseña para confirmar.',
            'current_password.current_password' => 'La contraseña no es correcta.',
            'confirmo.accepted' => 'Marca la casilla para confirmar que entiendes que no se puede deshacer.',
        ]);

        // Nunca dejar el sistema sin administradores
        $esAdmin = $usuario->tieneRol('administrador');
        $administradoresActivos = Usuario::where('estado', true)
            ->whereHas('roles', fn ($q) => $q->where('tipo_de_rol', 'administrador'))
            ->count();

        if ($esAdmin && $administradoresActivos <= 1) {
            return redirect()->route('perfil')
                ->with('tab', 'seguridad')
                ->withErrors(['current_password' => 'Eres el único administrador. Crea otro antes de eliminar tu cuenta.'], 'eliminar');
        }

        // Las llaves foraneas con ON DELETE CASCADE borran sus postulaciones, cotizaciones, etc.
        $usuario->delete();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('inicio')->with('exito', 'Tu cuenta fue eliminada. ¡Gracias por haber sido parte de Soluciones N!');
    }
}

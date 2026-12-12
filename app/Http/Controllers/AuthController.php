<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegistroRequest;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function mostrar()
    {
        return view('acceso');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credenciales = [
            'correo' => $request->validated('correo'),
            'password' => $request->validated('password'),
            'estado' => true, // un usuario desactivado no puede entrar
        ];

        if (! Auth::attempt($credenciales, $request->boolean('recordar'))) {
            // Mensaje generico: no revela si el correo existe o no.
            return redirect()->to(route('acceso') . '#iniciar')
                ->withInput($request->only('correo', 'formulario'))
                ->withErrors(['correo' => 'Correo o contraseña incorrectos.'], 'login');
        }

        // Nuevo ID de sesion al autenticar: evita fijacion de sesion.
        $request->session()->regenerate();

        // El administrador entra directo a su panel; los demas al inicio.
        $destino = Auth::user()->tieneRol('administrador') ? route('admin.panel') : route('inicio');

        return redirect()->intended($destino);
    }

    public function registrar(RegistroRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        $usuario = DB::transaction(function () use ($datos) {
            $usuario = Usuario::create([
                'nombre' => $datos['nombre'],
                'correo' => $datos['correo'],
                'telefono' => $datos['telefono'],
                'password' => $datos['password'], // el cast "hashed" la encripta
                'estado' => true,
            ]);

            // El registro publico SIEMPRE crea un cliente; el rol no viene del formulario.
            $rol = Rol::where('tipo_de_rol', 'cliente')->firstOrFail();
            $usuario->roles()->attach($rol->id_rol, ['Descripcion' => 'Registro desde el sitio web']);

            return $usuario;
        });

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->intended(route('inicio'))->with('exito', '¡Cuenta creada! Ya puedes pedir tu cotización.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('inicio');
    }
}

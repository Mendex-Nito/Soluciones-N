<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UsuarioResource;
use App\Models\Usuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthApiController extends Controller
{
    // POST /api/login -> valida credenciales y entrega un token
    public function login(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'correo' => ['required', 'email'],
            'password' => ['required', 'string'],
            'dispositivo' => ['nullable', 'string', 'max:60'], // nombre que se le pone al token
        ]);

        $usuario = Usuario::where('correo', mb_strtolower($datos['correo']))
            ->where('estado', true)
            ->first();

        // Mensaje generico: no revela si el correo existe.
        if (! $usuario || ! Hash::check($datos['password'], $usuario->password)) {
            return response()->json(['message' => 'Correo o contraseña incorrectos.'], 401);
        }

        // En la BD solo se guarda el HASH del token; el texto plano se entrega esta unica vez.
        $token = $usuario->createToken($datos['dispositivo'] ?? 'api')->plainTextToken;

        return response()->json([
            'token' => $token,
            'tipo' => 'Bearer',
            'usuario' => new UsuarioResource($usuario->load('roles')),
        ]);
    }

    // GET /api/me -> datos del usuario dueño del token
    public function me(Request $request): UsuarioResource
    {
        return new UsuarioResource($request->user()->load('roles'));
    }

    // POST /api/logout -> revoca SOLO el token con el que se hizo la peticion
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Sesión cerrada. El token fue revocado.']);
    }
}

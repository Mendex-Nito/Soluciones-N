<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * En la API todo debe responder JSON. Sin la cabecera "Accept: application/json",
 * Laravel respondería una redirección HTML cuando falla la validación o falta el token.
 */
class ForzarJson
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->headers->set('Accept', 'application/json');

        return $next($request);
    }
}

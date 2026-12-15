<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Verifica que el usuario tenga uno de los roles permitidos.
     */
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {

        // Obtener el usuario autenticado.
        $user = $request->user();

        // Bloquear si no existe una sesión autenticada.
        if (!$user) {
            abort(401, 'Debes iniciar sesión.');
        }

        // Bloquear usuarios sin rol asignado.
        if (!$user->role || !$user->role->is_active) {
            abort(403, 'Tu rol no está activo o no tienes permisos.');
        }

        // Comprobar si el rol del usuario está permitido.
        if (!in_array($user->role->slug, $roles, true)) {
            abort(403, 'No tienes permisos para acceder a este módulo.');
        }

        // Permitir continuar con la solicitud.
        return $next($request);
    }
}
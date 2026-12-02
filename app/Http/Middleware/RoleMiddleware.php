<?php

namespace App\Http\Middleware;

use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Throwable;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        string $role
    ) {
        try {
            $user = $request->user();

            if (! $user) {
                return ApiResponse::error(
                    'Debes iniciar sesión',
                    401
                );
            }

            if ($user->role !== $role) {
                return ApiResponse::error(
                    'No tienes permiso para realizar esta acción',
                    403
                );
            }

            return $next($request);
        } catch (Throwable $e) {
            return ApiResponse::error(
                'No se pudieron comprobar tus permisos',
                403
            );
        }
    }
}
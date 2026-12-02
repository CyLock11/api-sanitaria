<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use Throwable;

class TokenAuth
{
    public function handle(Request $request, Closure $next)
    {
        try {
            $plainTextToken = $request->bearerToken()
                ?: $request->input('token')
                ?: $request->query('token');

            if (! $plainTextToken) {
                return ApiResponse::error(
                    'Debes enviar un token válido',
                    401
                );
            }

            $accessToken = PersonalAccessToken::findToken($plainTextToken);

            if (
                ! $accessToken
                || ! ($accessToken->tokenable instanceof User)
            ) {
                return ApiResponse::error(
                    'El token no es válido',
                    401
                );
            }

            $user = $accessToken->tokenable;

            $request->setUserResolver(function () use ($user) {
                return $user;
            });

            return $next($request);
        } catch (Throwable $e) {
            return ApiResponse::error(
                'No se pudo validar el token',
                401
            );
        }
    }
}
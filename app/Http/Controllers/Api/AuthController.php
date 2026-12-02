<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Throwable;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        try {
            $data = $request->validate([
                'name' => [
                    'required',
                    'string',
                    'max:255',
                ],
                'email' => [
                    'required',
                    'email',
                    'max:255',
                    'unique:users,email',
                ],
                'password' => [
                    'required',
                    'string',
                    'min:8',
                ],
                'weight' => [
                    'nullable',
                    'numeric',
                    'min:1',
                    'max:500',
                ],
                'height' => [
                    'nullable',
                    'numeric',
                    'min:30',
                    'max:300',
                ],
                'allergies' => [
                    'nullable',
                    'array',
                ],
                'allergies.*' => [
                    'string',
                    'max:100',
                ],
            ]);

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'patient',
                'weight' => $data['weight'] ?? null,
                'height' => $data['height'] ?? null,
                'allergies' => $data['allergies'] ?? [],
            ]);

            $token = $user->createToken('postman')->plainTextToken;

            return ApiResponse::success(
                'Usuario registrado correctamente',
                [
                    'user' => $user,
                    'token' => $token,
                ],
                201
            );
        } catch (ValidationException $e) {
            return ApiResponse::error(
                'Los datos enviados no son válidos',
                422,
                $e->errors()
            );
        } catch (Throwable $e) {
            return ApiResponse::error(
                'No se pudo registrar el usuario',
                500
            );
        }
    }

    public function login(Request $request)
    {
        try {
            $data = $request->validate([
                'email' => [
                    'required',
                    'email',
                ],
                'password' => [
                    'required',
                    'string',
                ],
            ]);

            $user = User::where('email', $data['email'])->first();

            if (
                ! $user
                || ! Hash::check($data['password'], $user->password)
            ) {
                return ApiResponse::error(
                    'El correo o la contraseña no son correctos',
                    401
                );
            }

            $token = $user->createToken('postman')->plainTextToken;

            return ApiResponse::success(
                'Login correcto',
                [
                    'user' => $user,
                    'token' => $token,
                ]
            );
        } catch (ValidationException $e) {
            return ApiResponse::error(
                'Los datos enviados no son válidos',
                422,
                $e->errors()
            );
        } catch (Throwable $e) {
            return ApiResponse::error(
                'No se pudo iniciar sesión',
                500
            );
        }
    }
}
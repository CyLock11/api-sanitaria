<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PatientController extends Controller
{
    public function me(Request $request)
    {
        try {
            $patient = User::with([
                'patientHistory.doctor:id,name,email',
            ])->findOrFail($request->user()->id);

            return ApiResponse::success(
                'Ficha médica del paciente',
                $patient
            );
        } catch (\Throwable $e) {
            return ApiResponse::error(
                'No se pudo consultar la ficha médica',
                500
            );
        }
    }

    public function updateVitals(Request $request)
    {
        try {
            $data = $request->validate([
                'weight' => [
                    'sometimes',
                    'numeric',
                    'min:1',
                    'max:500',
                ],
                'height' => [
                    'sometimes',
                    'numeric',
                    'min:30',
                    'max:300',
                ],
            ]);

            if (count($data) === 0) {
                return ApiResponse::error(
                    'Debes enviar weight, height o ambos',
                    422
                );
            }

            $patient = $request->user();
            $patient->update($data);

            return ApiResponse::success(
                'Datos biométricos actualizados',
                $patient->fresh()
            );
        } catch (ValidationException $e) {
            return ApiResponse::error(
                'Los datos biométricos no son válidos',
                422,
                $e->errors()
            );
        } catch (\Throwable $e) {
            return ApiResponse::error(
                'No se pudieron actualizar los datos biométricos',
                500
            );
        }
    }
}
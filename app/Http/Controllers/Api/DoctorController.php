<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MedicalHistory;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class DoctorController extends Controller
{
    public function showPatient(string $id)
    {
        try {
            $patient = User::where('role', 'patient')
                ->with([
                    'patientHistory.doctor:id,name,email',
                ])
                ->findOrFail($id);

            return ApiResponse::success(
                'Ficha completa del paciente',
                $patient
            );
        } catch (\Throwable $e) {
            return ApiResponse::error(
                'No se encontró el paciente',
                404
            );
        }
    }

    public function addHistory(Request $request, string $id)
    {
        try {
            $data = $request->validate([
                'visit_date' => [
                    'required',
                    'date',
                ],
                'diagnosis' => [
                    'required',
                    'string',
                    'max:255',
                ],
                'treatment' => [
                    'required',
                    'string',
                ],
                'notes' => [
                    'nullable',
                    'string',
                ],
            ]);

            $patient = User::where('role', 'patient')->findOrFail($id);

            $history = MedicalHistory::create([
                'patient_id' => $patient->id,
                'doctor_id' => $request->user()->id,
                'visit_date' => $data['visit_date'],
                'diagnosis' => $data['diagnosis'],
                'treatment' => $data['treatment'],
                'notes' => $data['notes'] ?? null,
            ]);

            return ApiResponse::success(
                'Entrada añadida al historial',
                $history,
                201
            );
        } catch (ValidationException $e) {
            return ApiResponse::error(
                'Los datos del historial no son válidos',
                422,
                $e->errors()
            );
        } catch (\Throwable $e) {
            return ApiResponse::error(
                'No se pudo añadir la entrada al historial',
                404
            );
        }
    }

    public function updateAllergies(Request $request, string $id)
    {
        try {
            $data = $request->validate([
                'allergies' => [
                    'required',
                    'array',
                ],
                'allergies.*' => [
                    'string',
                    'max:100',
                ],
            ]);

            $patient = User::where('role', 'patient')->findOrFail($id);

            $patient->update([
                'allergies' => $data['allergies'],
            ]);

            return ApiResponse::success(
                'Alergias actualizadas',
                [
                    'patient_id' => $patient->id,
                    'allergies' => $patient->fresh()->allergies,
                ]
            );
        } catch (ValidationException $e) {
            return ApiResponse::error(
                'La lista de alergias no es válida',
                422,
                $e->errors()
            );
        } catch (\Throwable $e) {
            return ApiResponse::error(
                'No se pudieron actualizar las alergias',
                404
            );
        }
    }
}
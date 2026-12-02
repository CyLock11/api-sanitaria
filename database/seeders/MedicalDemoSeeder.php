<?php

namespace Database\Seeders;

use App\Models\MedicalHistory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MedicalDemoSeeder extends Seeder
{
    public function run(): void
    {
        $doctor = User::updateOrCreate(
            ['email' => 'medico@salud.test'],
            [
                'name' => 'Dra. Elena García',
                'password' => Hash::make('Medico123!'),
                'role' => 'doctor',
                'weight' => 65,
                'height' => 168,
                'allergies' => [],
            ]
        );

        $patient1 = User::updateOrCreate(
            ['email' => 'paciente1@salud.test'],
            [
                'name' => 'Lucía López',
                'password' => Hash::make('Paciente123!'),
                'role' => 'patient',
                'weight' => 62,
                'height' => 165,
                'allergies' => ['penicilina'],
            ]
        );

        $patient2 = User::updateOrCreate(
            ['email' => 'paciente2@salud.test'],
            [
                'name' => 'Mario Sánchez',
                'password' => Hash::make('Paciente123!'),
                'role' => 'patient',
                'weight' => 81,
                'height' => 179,
                'allergies' => ['polen'],
            ]
        );

        MedicalHistory::firstOrCreate(
            [
                'patient_id' => $patient1->id,
                'doctor_id' => $doctor->id,
                'visit_date' => '2026-10-10',
                'diagnosis' => 'Rinitis alérgica',
            ],
            [
                'treatment' => 'Antihistamínico según indicación médica',
                'notes' => 'Revisión en cuatro semanas',
            ]
        );

        MedicalHistory::firstOrCreate(
            [
                'patient_id' => $patient2->id,
                'doctor_id' => $doctor->id,
                'visit_date' => '2026-10-12',
                'diagnosis' => 'Dolor lumbar leve',
            ],
            [
                'treatment' => 'Ejercicios de movilidad',
                'notes' => 'Solicitar una nueva valoración si persiste',
            ]
        );
    }
}
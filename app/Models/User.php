<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'weight',
        'height',
        'allergies',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'weight' => 'decimal:2',
            'height' => 'decimal:2',
            'allergies' => 'array',
        ];
    }

    public function patientHistory()
    {
        return $this->hasMany(MedicalHistory::class, 'patient_id');
    }

    public function doctorHistory()
    {
        return $this->hasMany(MedicalHistory::class, 'doctor_id');
    }
}
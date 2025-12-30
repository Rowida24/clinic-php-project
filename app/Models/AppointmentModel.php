<?php

namespace App\Models;

use CodeIgniter\Model;

class AppointmentModel extends Model
{
    protected $table = 'appointments';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['patient_id', 'doctor_id', 'appointment_date', 'appointment_time', 'status', 'notes', 'created_at', 'updated_at'];
    protected $useTimestamps = true;

    public function getAppointmentsForPatient($patientId)
    {
        return $this->select('appointments.*, doctors.id as doctor_id, users.name as doctor_name, specialties.name as specialty')
            ->join('doctors', 'doctors.id = appointments.doctor_id')
            ->join('users', 'users.id = doctors.user_id')
            ->join('specialties', 'specialties.id = doctors.specialty_id')
            ->where('patient_id', $patientId)
            ->orderBy('appointment_date', 'DESC')
            ->findAll();
    }
}

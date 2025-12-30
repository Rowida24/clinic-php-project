<?php

namespace App\Controllers\Patient;

use App\Controllers\BaseController;
use App\Models\AppointmentModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $appointmentModel = new AppointmentModel();
        $patientId = session()->get('id');

        // Get next upcoming confirmed appointment
        $nextAppointment = $appointmentModel->select('appointments.*, doctors.id as doctor_id, users.name as doctor_name, specialties.name as specialty')
            ->join('doctors', 'doctors.id = appointments.doctor_id')
            ->join('users', 'users.id = doctors.user_id')
            ->join('specialties', 'specialties.id = doctors.specialty_id')
            ->where('appointments.patient_id', $patientId)
            ->where('appointments.appointment_date >=', date('Y-m-d'))
            ->where('appointments.status', 'confirmed')
            ->orderBy('appointment_date', 'ASC')
            ->orderBy('appointment_time', 'ASC')
            ->first();

        // Get count of pending appointments
        $pendingCount = $appointmentModel->where('patient_id', $patientId)
            ->where('status', 'pending')
            ->countAllResults();

        $data = [
            'title' => 'لوحة التحكم',
            'nextAppointment' => $nextAppointment,
            'pendingCount' => $pendingCount
        ];

        return view('patient/dashboard', $data);
    }
}

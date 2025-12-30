<?php

namespace App\Controllers\Doctor;

use App\Controllers\BaseController;

class Patients extends BaseController
{
    public function index()
    {
        $doctorId = $this->getDoctorId();
        if (!$doctorId)
            return redirect()->to('login');

        $db = \Config\Database::connect();

        // distinct patients who have had appointments with this doctor
        $builder = $db->table('appointments');
        $builder->select('users.id, users.name, users.email, users.phone, MAX(appointments.appointment_date) as last_visit');
        $builder->join('users', 'users.id = appointments.patient_id');
        $builder->where('appointments.doctor_id', $doctorId);
        $builder->groupBy('users.id');
        $patients = $builder->get()->getResultArray();

        return view('doctor/patients/index', [
            'title' => 'مرضاي',
            'patients' => $patients
        ]);
    }

    public function show($patientId)
    {
        $doctorId = $this->getDoctorId();

        // Verify this patient belongs to doctor (optional: allow viewing if appointment exists)
        // For simplicity, we just fetch data

        $userModel = new \App\Models\UserModel();
        $patient = $userModel->find($patientId);

        if (!$patient || $patient['role'] != 'patient') {
            return redirect()->back()->with('error', 'Patient not found');
        }

        $appointmentModel = new \App\Models\AppointmentModel();

        // Fetch history with this doctor
        $history = $appointmentModel->where('patient_id', $patientId)
            ->where('doctor_id', $doctorId)
            ->orderBy('appointment_date', 'DESC')
            ->findAll();

        return view('doctor/patients/show', [
            'title' => 'ملف المريض',
            'patient' => $patient,
            'history' => $history
        ]);
    }

    private function getDoctorId()
    {
        $userId = session()->get('id');
        $doctorModel = new \App\Models\DoctorModel();
        $doctor = $doctorModel->where('user_id', $userId)->first();
        return $doctor ? $doctor['id'] : null;
    }
}

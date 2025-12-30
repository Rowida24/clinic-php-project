<?php

namespace App\Controllers\Patient;

use App\Controllers\BaseController;
use App\Models\AppointmentModel;
use App\Models\SpecialtyModel;
use App\Models\DoctorModel;
use App\Models\ScheduleModel;
use App\Models\UserModel;

class Appointments extends BaseController
{
    public function index()
    {
        $appointmentModel = new AppointmentModel();
        $patientId = session()->get('id');

        $appointments = $appointmentModel->select('appointments.*, users.name as doctor_name, specialties.name as specialty, doctors.id as doctor_id, users.id as doctor_user_id')
            ->join('doctors', 'doctors.id = appointments.doctor_id')
            ->join('users', 'users.id = doctors.user_id')
            ->join('specialties', 'specialties.id = doctors.specialty_id')
            ->where('appointments.patient_id', $patientId)
            ->orderBy('appointment_date', 'DESC')
            ->findAll();

        return view('patient/appointments', ['title' => 'حجوزاتي', 'appointments' => $appointments]);
    }

    public function book()
    {
        // If GET request, show form
        if ($this->request->getMethod() === 'get' || $this->request->getMethod() === 'GET') {
            $doctorModel = new DoctorModel();
            $specialtyModel = new SpecialtyModel();

            // To make it simple, we fetch all doctors and specialties
            $data = [
                'title' => 'Book Appointment',
                'doctors' => $doctorModel->getDoctorDetails(),
                'specialties' => $specialtyModel->findAll(),
            ];
            return view('patient/book_appointment', $data);
        }

        // POST request - Save Appointment
        $validation = \Config\Services::validation();
        $rules = [
            'doctor_id' => 'required|numeric',
            'date' => 'required|valid_date',
            'time' => 'required', // Validate time format later
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $appointmentModel = new AppointmentModel();
        $data = [
            'patient_id' => session('id'),
            'doctor_id' => $this->request->getPost('doctor_id'),
            'appointment_date' => $this->request->getPost('date'),
            'appointment_time' => $this->request->getPost('time'),
            'status' => 'pending',
            'notes' => $this->request->getPost('notes'),
        ];

        $appointmentModel->save($data);

        return redirect()->to('patient/dashboard')->with('success', 'Appointment booked successfully!');
    }
}

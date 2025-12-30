<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Appointments extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $appointments = $db->table('appointments')
            ->select('appointments.*, u.name as patient_name, d_u.name as doctor_name, s.name as specialty_name')
            ->join('users u', 'u.id = appointments.patient_id')
            ->join('doctors d', 'd.id = appointments.doctor_id')
            ->join('users d_u', 'd_u.id = d.user_id')
            ->join('specialties s', 's.id = d.specialty_id')
            ->orderBy('appointment_date', 'DESC')
            ->get()->getResultArray();

        $data = [
            'appointments' => $appointments,
            'title' => 'إدارة الحجوزات'
        ];
        return view('admin/appointments/index', $data);
    }

    public function edit($id)
    {
        $db = \Config\Database::connect();

        // Get Appointment Details
        $appointment = $db->table('appointments')
            ->select('appointments.*, u.name as patient_name')
            ->join('users u', 'u.id = appointments.patient_id')
            ->where('appointments.id', $id)
            ->get()->getRowArray();

        // Get Doctors for dropdown
        $doctors = $db->table('doctors')
            ->select('doctors.id, users.name, specialties.name as specialty_name')
            ->join('users', 'users.id = doctors.user_id')
            ->join('specialties', 'specialties.id = doctors.specialty_id')
            ->get()->getResultArray();

        return view('admin/appointments/edit', [
            'appointment' => $appointment,
            'doctors' => $doctors,
            'title' => 'تعديل موعد'
        ]);
    }

    public function update($id)
    {
        $db = \Config\Database::connect();

        $data = [
            'doctor_id' => $this->request->getPost('doctor_id'),
            'appointment_date' => $this->request->getPost('appointment_date'),
            'appointment_time' => $this->request->getPost('appointment_time'),
            'status' => $this->request->getPost('status'),
            'notes' => $this->request->getPost('notes'),
        ];

        $db->table('appointments')->where('id', $id)->update($data);

        // Notify patient
        $appointment = $db->table('appointments')->where('id', $id)->get()->getRowArray();
        $db->table('notifications')->insert([
            'user_id' => $appointment['patient_id'],
            'message' => 'قام المسؤول بتحديث تفاصيل موعدك بتاريخ ' . $data['appointment_date'],
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('admin/appointments')->with('success', 'تم تحديث الموعد بنجاح.');
    }

    public function delete($id)
    {
        $db = \Config\Database::connect();
        $db->table('appointments')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'تم حذف الموعد بنجاح.');
    }
}

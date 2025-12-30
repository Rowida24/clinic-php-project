<?php

namespace App\Controllers\Doctor;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $userId = session()->get('id');

        // Get doctor details
        $doctor = $db->table('doctors')->where('user_id', $userId)->get()->getRowArray();

        if (!$doctor) {
            // Should not happen if middleware works, but safety check
            return redirect()->to('login');
        }

        $doctorId = $doctor['id'];
        $today = date('Y-m-d');

        // Stats: Today's Appointments
        $todayAppointmentsCount = $db->table('appointments')
            ->where('doctor_id', $doctorId)
            ->where('appointment_date', $today)
            ->where('status !=', 'cancelled')
            ->countAllResults();

        // Stats: Pending Requests
        $pendingRequestsCount = $db->table('appointments')
            ->where('doctor_id', $doctorId)
            ->where('status', 'pending')
            ->countAllResults();

        // Upcoming Appointments
        $upcomingAppointments = $db->table('appointments')
            ->select('appointments.*, users.name as patient_name')
            ->join('users', 'users.id = appointments.patient_id')
            ->where('doctor_id', $doctorId)
            ->where('appointment_date >=', $today)
            ->where('status', 'confirmed')
            ->orderBy('appointment_date', 'ASC')
            ->orderBy('appointment_time', 'ASC')
            ->limit(5)
            ->get()->getResultArray();

        // Notifications
        $notifications = $db->table('notifications')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        $data = [
            'doctor' => $doctor,
            'today_count' => $todayAppointmentsCount,
            'pending_count' => $pendingRequestsCount,
            'upcoming' => $upcomingAppointments,
            'notifications' => $notifications,
            'title' => 'لوحة التحكم'
        ];

        return view('doctor/dashboard', $data);
    }
}

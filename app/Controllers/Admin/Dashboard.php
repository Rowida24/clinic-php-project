<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        // Stats
        $patientsCount = $db->table('users')->where('role', 'patient')->countAllResults();
        $doctorsCount = $db->table('users')->where('role', 'doctor')->countAllResults();
        $appointmentsToday = $db->table('appointments')->where('appointment_date', date('Y-m-d'))->countAllResults();

        $firstDayOfMonth = date('Y-m-01');
        $lastDayOfMonth = date('Y-m-t');
        $appointmentsMonth = $db->table('appointments')
            ->where('appointment_date >=', $firstDayOfMonth)
            ->where('appointment_date <=', $lastDayOfMonth)
            ->countAllResults();

        $data = [
            'patients_count' => $patientsCount,
            'doctors_count' => $doctorsCount,
            'today_appointments' => $appointmentsToday,
            'month_appointments' => $appointmentsMonth,
            'title' => 'لوحة التحكم'
        ];

        return view('admin/dashboard', $data);
    }
}

<?php

namespace App\Controllers\Doctor;

use App\Controllers\BaseController;

class Schedule extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $userId = session()->get('id');
        $doctor = $db->table('doctors')->where('user_id', $userId)->get()->getRowArray();

        // Get existing schedule
        $existingSchedules = $db->table('schedules')
            ->where('doctor_id', $doctor['id'])
            ->get()->getResultArray();

        // Map to keyed array for easier view handling
        $scheduleMap = [];
        foreach ($existingSchedules as $sch) {
            $scheduleMap[$sch['day_of_week']] = $sch;
        }

        $days = [
            'Saturday' => 'السبت',
            'Sunday' => 'الأحد',
            'Monday' => 'الاثنين',
            'Tuesday' => 'الثلاثاء',
            'Wednesday' => 'الأربعاء',
            'Thursday' => 'الخميس',
            'Friday' => 'الجمعة'
        ];

        $data = [
            'doctor' => $doctor,
            'scheduleMap' => $scheduleMap,
            'days' => $days,
            'title' => 'إدارة جدول العمل'
        ];

        return view('doctor/schedule', $data);
    }

    public function update()
    {
        $db = \Config\Database::connect();
        $userId = session()->get('id');
        $doctor = $db->table('doctors')->where('user_id', $userId)->get()->getRowArray();
        $doctorId = $doctor['id'];

        // 1. Update Session Duration
        $duration = $this->request->getPost('session_duration');
        if ($duration) {
            $db->table('doctors')->where('id', $doctorId)->update(['session_duration' => $duration]);
        }

        // 2. Update Schedules
        $days = $this->request->getPost('days'); // Array of days
        $startTimes = $this->request->getPost('start_time'); // Array keyed by day
        $endTimes = $this->request->getPost('end_time'); // Array keyed by day
        $activeDays = $this->request->getPost('active_days') ?? []; // Array of days that are checked

        // We will loop through all possible days defined in our system logic to clear/set
        $allDays = ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

        foreach ($allDays as $day) {
            $isAvailable = in_array($day, $activeDays) ? 1 : 0;
            $startTime = $startTimes[$day] ?? '09:00:00';
            $endTime = $endTimes[$day] ?? '17:00:00';

            // Check if exists
            $exists = $db->table('schedules')
                ->where('doctor_id', $doctorId)
                ->where('day_of_week', $day)
                ->countAllResults() > 0;

            $data = [
                'doctor_id' => $doctorId,
                'day_of_week' => $day,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'is_available' => $isAvailable,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            if ($exists) {
                $db->table('schedules')
                    ->where('doctor_id', $doctorId)
                    ->where('day_of_week', $day)
                    ->update($data);
            } else {
                $data['created_at'] = date('Y-m-d H:i:s');
                $db->table('schedules')->insert($data);
            }
        }

        return redirect()->back()->with('success', 'تم تحديث جدول العمل بنجاح.');
    }
}

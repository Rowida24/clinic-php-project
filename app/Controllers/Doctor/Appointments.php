<?php

namespace App\Controllers\Doctor;

use App\Controllers\BaseController;

class Appointments extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $userId = session()->get('id');
        $doctor = $db->table('doctors')->where('user_id', $userId)->get()->getRowArray();
        $doctorId = $doctor['id'];

        $filter = $this->request->getGet('filter') ?? 'active';

        $builder = $db->table('appointments')
            ->select('appointments.*, users.name as patient_name, users.phone as patient_phone')
            ->join('users', 'users.id = appointments.patient_id')
            ->where('doctor_id', $doctorId);

        if ($filter == 'today') {
            $builder->where('appointment_date', date('Y-m-d'));
        } elseif ($filter == 'pending') {
            $builder->where('status', 'pending');
            $builder->where('appointment_date >=', date('Y-m-d'));
        } elseif ($filter == 'active') {
            // Show today and future appointments
            $builder->where('appointment_date >=', date('Y-m-d'));
        }
        // If 'all', we might show everything, but requirement says remove past. 
        // User said: "after appointment passed it should be removed from list".
        // valid for 'active' default filter.

        $appointments = $builder->orderBy('appointment_date', 'ASC') // Upcoming first
            ->orderBy('appointment_time', 'ASC')
            ->get()->getResultArray();

        $data = [
            'appointments' => $appointments,
            'filter' => $filter,
            'title' => 'إدارة الحجوزات'
        ];

        return view('doctor/appointments', $data);
    }

    public function updateStatus($id)
    {
        $db = \Config\Database::connect();
        $action = $this->request->getPost('action');

        $data = [];
        if ($action == 'confirm') {
            $data['status'] = 'confirmed';
        } elseif ($action == 'cancel') {
            $data['status'] = 'cancelled';
        } elseif ($action == 'postpone') {
            $newDate = $this->request->getPost('new_date');
            $newTime = $this->request->getPost('new_time');

            if ($newDate && $newTime) {
                $data['appointment_date'] = $newDate;
                $data['appointment_time'] = $newTime;
                $data['status'] = 'confirmed';
            } else {
                return redirect()->back()->with('error', 'يجب تحديد موعد جديد للتأجيل.');
            }
        } elseif ($action == 'complete') {
            $data['status'] = 'completed';
        }

        $db->table('appointments')->where('id', $id)->update($data);

        // Notification
        $appointment = $db->table('appointments')->where('id', $id)->get()->getRowArray();
        $msg = "تم تحديث حالة موعدك إلى " . $this->translateStatus($data['status']);
        if ($action == 'postpone')
            $msg = "تم تأجيل موعدك إلى " . $data['appointment_date'] . ' ' . $data['appointment_time'];

        $db->table('notifications')->insert([
            'user_id' => $appointment['patient_id'],
            'message' => $msg,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->back()->with('success', 'تم تحديث الموعد بنجاح.');
    }

    public function createFollowUp()
    {
        $rules = [
            'patient_id' => 'required|numeric',
            'date' => 'required|valid_date',
            'time' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'بيانات غير صالحة.');
        }

        $db = \Config\Database::connect();
        $userId = session()->get('id');
        $doctor = $db->table('doctors')->where('user_id', $userId)->get()->getRowArray();

        $data = [
            'patient_id' => $this->request->getPost('patient_id'),
            'doctor_id' => $doctor['id'],
            'appointment_date' => $this->request->getPost('date'),
            'appointment_time' => $this->request->getPost('time'),
            'notes' => $this->request->getPost('notes'),
            'status' => 'confirmed', // Follow-ups usually confirmed by doctor
            'type' => 'follow_up',
            'created_at' => date('Y-m-d H:i:s')
        ];

        $db->table('appointments')->insert($data);

        // Notify patient
        $db->table('notifications')->insert([
            'user_id' => $data['patient_id'],
            'message' => "قام الدكتور " . session()->get('name') . " بتحديد موعد مراجعة بتاريخ " . $data['appointment_date'] . " الساعة " . $data['appointment_time'],
            'created_at' => date('Y-m-d H:i:s'),
            'type' => 'reschedule' // closely appropriate
        ]);

        return redirect()->back()->with('success', 'تم حجز موعد المراجعة بنجاح.');
    }

    private function translateStatus($status)
    {
        $map = [
            'confirmed' => 'مؤكد',
            'cancelled' => 'ملغي',
            'completed' => 'مكتمل',
            'pending' => 'قيد الانتظار'
        ];
        return $map[$status] ?? $status;
    }
}

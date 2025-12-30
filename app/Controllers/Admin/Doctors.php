<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Doctors extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $doctors = $db->table('doctors')
            ->select('doctors.*, users.name, users.email, users.phone, users.is_active, specialties.name as specialty_name')
            ->join('users', 'users.id = doctors.user_id')
            ->join('specialties', 'specialties.id = doctors.specialty_id')
            ->get()->getResultArray();

        $data = [
            'doctors' => $doctors,
            'title' => 'إدارة الأطباء'
        ];
        return view('admin/doctors/index', $data);
    }

    public function create()
    {
        $db = \Config\Database::connect();
        $specialties = $db->table('specialties')->get()->getResultArray();

        return view('admin/doctors/create', [
            'specialties' => $specialties,
            'title' => 'إضافة طبيب جديد'
        ]);
    }

    public function store()
    {
        $db = \Config\Database::connect();

        $email = $this->request->getPost('email');
        // Simple check if email exists
        if ($db->table('users')->where('email', $email)->countAllResults() > 0) {
            return redirect()->back()->with('error', 'البريد الإلكتروني مسجل مسبقاً.');
        } # In real app, use validation service

        // 1. Create User
        $userData = [
            'name' => $this->request->getPost('name'),
            'email' => $email,
            'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'phone' => $this->request->getPost('phone'),
            'role' => 'doctor',
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ];
        $db->table('users')->insert($userData);
        $userId = $db->insertID();

        // 2. Create Doctor Profile
        $doctorData = [
            'user_id' => $userId,
            'specialty_id' => $this->request->getPost('specialty_id'),
            'bio' => $this->request->getPost('bio'),
            'experience_years' => $this->request->getPost('experience_years'),
            'consultation_price' => $this->request->getPost('consultation_price'),
            'session_duration' => 30, // Default
            'is_verified' => 1
        ];
        $db->table('doctors')->insert($doctorData);

        return redirect()->to('admin/doctors')->with('success', 'تم إضافة الطبيب بنجاح.');
    }

    public function edit($id)
    {
        $db = \Config\Database::connect();
        $doctor = $db->table('doctors')
            ->select('doctors.*, users.name, users.email, users.phone')
            ->join('users', 'users.id = doctors.user_id')
            ->where('doctors.id', $id)
            ->get()->getRowArray();

        $specialties = $db->table('specialties')->get()->getResultArray();

        return view('admin/doctors/edit', [
            'doctor' => $doctor,
            'specialties' => $specialties,
            'title' => 'تعديل بيانات الطبيب'
        ]);
    }

    public function update($id)
    {
        $db = \Config\Database::connect();

        // Get user_id from doctor record
        $doctor = $db->table('doctors')->select('user_id')->where('id', $id)->get()->getRowArray();
        $userId = $doctor['user_id'];

        // 1. Update User
        $userData = [
            'name' => $this->request->getPost('name'),
            'phone' => $this->request->getPost('phone'),
        ];
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $userData['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }
        $db->table('users')->where('id', $userId)->update($userData);

        // 2. Update Doctor Details
        $doctorData = [
            'specialty_id' => $this->request->getPost('specialty_id'),
            'bio' => $this->request->getPost('bio'),
            'experience_years' => $this->request->getPost('experience_years'),
            'consultation_price' => $this->request->getPost('consultation_price'),
        ];
        $db->table('doctors')->where('id', $id)->update($doctorData);

        return redirect()->to('admin/doctors')->with('success', 'تم تحديث بيانات الطبيب بنجاح.');
    }

    public function toggleStatus($id)
    {
        $db = \Config\Database::connect();
        $doctor = $db->table('doctors')->select('user_id')->where('id', $id)->get()->getRowArray();
        $userId = $doctor['user_id'];

        $user = $db->table('users')->select('is_active')->where('id', $userId)->get()->getRowArray();
        $newStatus = $user['is_active'] ? 0 : 1;

        $db->table('users')->where('id', $userId)->update(['is_active' => $newStatus]);

        $msg = $newStatus ? 'تم تفعيل الحساب.' : 'تم تعطيل الحساب.';
        return redirect()->back()->with('success', $msg);
    }
}

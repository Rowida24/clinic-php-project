<?php

namespace App\Controllers\Doctor;

use App\Controllers\BaseController;

class Profile extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $userId = session()->get('id');

        $builder = $db->table('doctors');
        $builder->select('doctors.*, users.name, users.email, users.phone, specialties.name as specialty_name');
        $builder->join('users', 'users.id = doctors.user_id');
        $builder->join('specialties', 'specialties.id = doctors.specialty_id');
        $builder->where('user_id', $userId);
        $doctor = $builder->get()->getRowArray();

        $specialties = $db->table('specialties')->get()->getResultArray();

        $data = [
            'doctor' => $doctor,
            'specialties' => $specialties,
            'title' => 'الملف الشخصي'
        ];

        return view('doctor/profile', $data);
    }

    public function update()
    {
        $db = \Config\Database::connect();
        $userId = session()->get('id');

        // Validation rules would be here

        $name = $this->request->getPost('name');
        $phone = $this->request->getPost('phone');
        $bio = $this->request->getPost('bio');
        $price = $this->request->getPost('consultation_price');
        $specialtyId = $this->request->getPost('specialty_id');

        // 1. Update Users Table
        $db->table('users')->where('id', $userId)->update([
            'name' => $name,
            'phone' => $phone
        ]);

        // 2. Handle Image Upload
        $file = $this->request->getFile('image');
        $imageName = null;
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $imageName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/doctors', $imageName);
        }

        // 3. Update Doctors Table
        $doctorData = [
            'bio' => $bio,
            'consultation_price' => $price,
            'specialty_id' => $specialtyId
        ];

        if ($imageName) {
            $doctorData['image'] = $imageName;
        }

        $db->table('doctors')->where('user_id', $userId)->update($doctorData);

        return redirect()->back()->with('success', 'تم تحديث الملف الشخصي بنجاح.');
    }
}

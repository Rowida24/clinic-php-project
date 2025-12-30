<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Specialties extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $specialties = $db->table('specialties')->get()->getResultArray();

        $data = [
            'specialties' => $specialties,
            'title' => 'إدارة التخصصات'
        ];
        return view('admin/specialties/index', $data);
    }

    public function create()
    {
        $db = \Config\Database::connect();
        $name = $this->request->getPost('name');
        $description = $this->request->getPost('description');
        $icon = $this->request->getPost('icon') ?? 'fa-stethoscope';

        $db->table('specialties')->insert([
            'name' => $name,
            'description' => $description,
            'icon' => $icon,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->back()->with('success', 'تم إضافة التخصص بنجاح.');
    }

    public function update($id)
    {
        $db = \Config\Database::connect();
        $name = $this->request->getPost('name');
        $description = $this->request->getPost('description');
        $icon = $this->request->getPost('icon');

        $data = [
            'name' => $name,
            'description' => $description,
            'icon' => $icon ?? 'fa-stethoscope'
        ];

        $db->table('specialties')->where('id', $id)->update($data);

        return redirect()->back()->with('success', 'تم تحديث التخصص بنجاح.');
    }

    public function delete($id)
    {
        $db = \Config\Database::connect();
        $db->table('specialties')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'تم حذف التخصص بنجاح.');
    }
}

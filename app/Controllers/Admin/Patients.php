<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Patients extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $patients = $db->table('users')
            ->where('role', 'patient')
            ->get()->getResultArray();

        $data = [
            'patients' => $patients,
            'title' => 'إدارة المرضى'
        ];
        return view('admin/patients/index', $data);
    }

    public function toggleStatus($id)
    {
        $db = \Config\Database::connect();
        $user = $db->table('users')->select('is_active')->where('id', $id)->get()->getRowArray();
        $newStatus = $user['is_active'] ? 0 : 1;

        $db->table('users')->where('id', $id)->update(['is_active' => $newStatus]);

        $msg = $newStatus ? 'تم تفعيل الحساب.' : 'تم تعطيل الحساب.';
        return redirect()->back()->with('success', $msg);
    }
}

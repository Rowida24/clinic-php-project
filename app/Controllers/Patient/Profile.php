<?php

namespace App\Controllers\Patient;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Profile extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $user = $userModel->find(session()->get('id'));

        return view('patient/profile', ['title' => 'حسابي', 'user' => $user]);
    }

    public function update()
    {
        $rules = [
            'name' => 'required|min_length[3]',
            'email' => 'required|valid_email|is_unique[users.email,id,' . session()->get('id') . ']',
            'phone' => 'required|min_length[10]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $userModel = new UserModel();
            $data = [
                'name' => $this->request->getPost('name'),
                'email' => $this->request->getPost('email'),
                'phone' => $this->request->getPost('phone'),
            ];

            if (!$userModel->update(session()->get('id'), $data)) {
                return redirect()->back()->withInput()->with('errors', $userModel->errors());
            }

            // Update session name if changed
            session()->set('name', $data['name']);

            return redirect()->back()->with('success', 'تم تحديث البيانات بنجاح.');
        } catch (\Exception $e) {
            log_message('error', 'Profile update failed: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('errors', ['error' => 'حدث خطأ أثناء التحديث. الرجاء المحاولة مرة أخرى.']);
        }
    }

    public function changePassword()
    {
        $rules = [
            'current_password' => 'required',
            'new_password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors_password', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $user = $userModel->find(session()->get('id'));

        // Verify with password_hash field
        if (!password_verify($this->request->getPost('current_password'), $user['password_hash'])) {
            return redirect()->back()->with('errors_password', ['current_password' => 'كلمة المرور الحالية غير صحيحة.']);
        }

        $userModel->update(session()->get('id'), ['password_hash' => password_hash($this->request->getPost('new_password'), PASSWORD_DEFAULT)]);

        return redirect()->back()->with('success', 'تم تغيير كلمة المرور بنجاح.');
    }
}

<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectBasedOnRole();
        }
        return view('auth/login');
    }

    public function attemptLogin()
    {
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        if ($user) {
            if (password_verify($password, $user['password_hash'])) {
                $sessionData = [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $user['role'],
                    'isLoggedIn' => true,
                ];
                session()->set($sessionData);
                return $this->redirectBasedOnRole();
            }
        }

        return redirect()->back()->withInput()->with('error', 'Invalid login credentials.');
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectBasedOnRole();
        }
        return view('auth/register');
    }

    public function attemptRegister()
    {
        $rules = [
            'name' => 'required|min_length[3]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role' => 'required|in_list[patient,doctor]', // Admin created manually usually, or specific flow
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => $this->request->getPost('role'),
            'phone' => $this->request->getPost('phone'),
        ];

        $userModel->save($data);

        // If Doctor, need to ask for more info or create empty doctor record? 
        // For now, let's just create the user. Doctor profile can be filled later.
        if ($data['role'] === 'doctor') {
            // Ideally create an entry in doctors table
            $doctorModel = new \App\Models\DoctorModel();
            $doctorModel->save(['user_id' => $userModel->getInsertID()]);
        }
        // If Patient, creating entry in patients schema if we had one (we rely on users for patient base info right now)

        return redirect()->to('/login')->with('success', 'Registration successful! Please login.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    private function redirectBasedOnRole()
    {
        $role = session()->get('role');
        if ($role == 'admin') {
            return redirect()->to('/admin/dashboard');
        } elseif ($role == 'doctor') {
            return redirect()->to('/doctor/dashboard');
        } else {
            return redirect()->to('/patient/dashboard');
        }
    }
}

<?php

namespace App\Controllers;

use App\Models\DoctorModel;
use App\Models\SpecialtyModel;

class Home extends BaseController
{
    public function index()
    {
        $doctorModel = new DoctorModel();
        $specialtyModel = new SpecialtyModel();

        $data = [
            'title' => 'الرئيسية',
            'doctors' => $doctorModel->getDoctorDetails(null), // Limit logic could be added in model
            'specialties' => $specialtyModel->findAll(),
        ];

        return view('home', $data);
    }

    public function about()
    {
        return view('about', ['title' => 'حول العيادة']);
    }

    public function contact()
    {
        return view('contact', ['title' => 'تواصل معنا']);
    }

    public function sendMessage()
    {
        // In a real application, you would validate input and send email here
        // $name = $this->request->getPost('name');
        // $email = $this->request->getPost('email');
        // $message = $this->request->getPost('message');

        // Simulating success
        return redirect()->to('contact')->with('success', 'تم إرسال رسالتك بنجاح. سنقوم بالرد عليك قريباً.');
    }

    public function services()
    {
        $specialtyModel = new SpecialtyModel();
        $data = [
            'title' => 'خدماتنا',
            'specialties' => $specialtyModel->findAll(),
        ];
        return view('services_list', $data);
    }

    public function doctors()
    {
        $doctorModel = new DoctorModel();
        $specialtyId = $this->request->getGet('specialty');

        if ($specialtyId) {
            $doctors = $doctorModel->select('doctors.*, users.name, users.phone, specialties.name as specialty')
                ->join('users', 'users.id = doctors.user_id')
                ->join('specialties', 'specialties.id = doctors.specialty_id')
                ->where('specialty_id', $specialtyId)
                ->findAll();
        } else {
            $doctors = $doctorModel->getDoctorDetails();
        }

        return view('doctors_list', ['title' => 'أطباءنا', 'doctors' => $doctors]);
    }

    public function doctorProfile($id)
    {
        $doctorModel = new DoctorModel();
        $doctor = $doctorModel->getDoctorDetails($id);

        if (!$doctor) {
            return redirect()->to('doctors');
        }

        // Fetch Schedule
        $db = \Config\Database::connect();
        $schedules = $db->table('schedules')->where('doctor_id', $doctor['id'])->get()->getResultArray();

        $scheduleMap = [];
        foreach ($schedules as $sch) {
            $scheduleMap[$sch['day_of_week']] = $sch;
        }

        $daysEnglish = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $daysArabic = [
            'Sunday' => 'الأحد',
            'Monday' => 'الاثنين',
            'Tuesday' => 'الثلاثاء',
            'Wednesday' => 'الأربعاء',
            'Thursday' => 'الخميس',
            'Friday' => 'الجمعة',
            'Saturday' => 'السبت'
        ];

        return view('doctor_profile', [
            'title' => $doctor['name'],
            'doctor' => $doctor,
            'scheduleMap' => $scheduleMap,
            'daysEnglish' => $daysEnglish,
            'daysArabic' => $daysArabic
        ]);
    }
}

<?php

namespace App\Controllers\Patient;

use App\Controllers\BaseController;
use App\Models\NotificationModel;

class Notifications extends BaseController
{
    public function index()
    {
        $model = new NotificationModel();
        $notifications = $model->where('user_id', session()->get('id'))
            ->orderBy('created_at', 'DESC')
            ->findAll();

        // Dummy data removed as per requirement
        if (empty($notifications)) {
            // Do nothing, view handles empty state
        }

        return view('patient/notifications', ['title' => 'الاشعارات', 'notifications' => $notifications]);
    }
}

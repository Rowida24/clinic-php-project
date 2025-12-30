<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Settings extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $settingsResult = $db->table('settings')->get()->getResultArray();

        // Map to key-value array
        $settings = [];
        foreach ($settingsResult as $s) {
            $settings[$s['setting_key']] = $s['setting_value'];
        }

        $data = [
            'settings' => $settings,
            'title' => 'إعدادات النظام'
        ];
        return view('admin/settings', $data);
    }

    public function update()
    {
        $db = \Config\Database::connect();

        $postData = $this->request->getPost();

        foreach ($postData as $key => $value) {
            // Check if key exists
            if ($db->table('settings')->where('setting_key', $key)->countAllResults() > 0) {
                $db->table('settings')->where('setting_key', $key)->update(['setting_value' => $value]);
            } else {
                $db->table('settings')->insert(['setting_key' => $key, 'setting_value' => $value]);
            }
        }

        return redirect()->back()->with('success', 'تم تحديث الإعدادات بنجاح.');
    }
}

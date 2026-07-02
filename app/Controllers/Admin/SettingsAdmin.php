<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingModel;

class SettingsAdmin extends BaseController
{
    protected $settingModel;

    public function __construct()
    {
        $this->settingModel = new SettingModel();
    }

    public function index()
    {
        $settingsRaw = $this->settingModel->findAll();
        $settings = [];
        foreach ($settingsRaw as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }

        $data = [
            'title'    => 'Pengaturan Kontak',
            'settings' => $settings
        ];

        return view('admin/settings/index', $data);
    }

    public function update()
    {
        $postData = $this->request->getPost();
        
        // Remove CSRF token if present
        if (isset($postData['csrf_test_name'])) {
            unset($postData['csrf_test_name']);
        }

        foreach ($postData as $key => $value) {
            if ($this->settingModel->find($key)) {
                $this->settingModel->update($key, ['setting_value' => $value]);
            } else {
                $this->settingModel->insert(['setting_key' => $key, 'setting_value' => $value]);
            }
        }

        return redirect()->to('/admin/settings')->with('success', 'Pengaturan berhasil diperbarui.');
    }
}

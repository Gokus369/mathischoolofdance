<?php

namespace App\Controllers\Admin;

use App\Models\SettingModel;

class Settings extends AdminController
{
    public function index(): string
    {
        return $this->render('settings', ['title' => 'Site settings', 's' => model(SettingModel::class)->allSettings()]);
    }

    public function save()
    {
        $rules = [
            'school_name'       => 'required|max_length[120]',
            'tagline'           => 'permit_empty|max_length[160]',
            'alt_name'          => 'permit_empty|max_length[120]',
            'location'          => 'permit_empty|max_length[120]',
            'address'           => 'permit_empty|max_length[400]',
            'whatsapp'          => ['label' => 'WhatsApp number', 'rules' => 'required|regex_match[/^\+?[0-9 ]{8,20}$/]'],
            'phone_display'     => 'permit_empty|max_length[40]',
            'email'             => 'permit_empty|valid_email|max_length[160]',
            'instagram'         => 'permit_empty|valid_url_strict[https]|max_length[255]',
            'founder_instagram' => 'permit_empty|valid_url_strict[https]|max_length[255]',
            'seo_title'         => 'required|max_length[120]',
            'seo_description'   => 'required|max_length[320]',
            'seo_keywords'      => 'permit_empty|max_length[500]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $in             = $this->validator->getValidated();
        $in['whatsapp'] = preg_replace('/\D+/', '', $in['whatsapp']);
        model(SettingModel::class)->saveMany($in);

        return $this->back('settings', 'Settings saved. The website now uses the new details.');
    }
}

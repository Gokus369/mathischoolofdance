<?php

namespace App\Controllers\Admin;

use App\Models\ProgramModel;

/** Shows the public website inside the admin, at desktop, tablet or phone size. */
class Preview extends AdminController
{
    public function index(): string
    {
        $pages = [
            '/'                        => 'Home',
            'programs'                 => 'Programs: upcoming',
            'programs?show=previous'   => 'Programs: previous',
            'gallery'                  => 'Gallery',
            'register'                 => 'Class registration',
        ];
        foreach (model(ProgramModel::class)->where('is_published', 1)->orderBy('start_date', 'DESC')->findAll(12) as $p) {
            $pages['programs/' . $p['slug']] = 'Program: ' . $p['title'];
        }

        // Only paths on this site may be opened in the preview.
        $start = (string) $this->request->getGet('page');
        if (! isset($pages[$start])) {
            $start = '/';
        }

        return $this->render('preview', [
            'title' => 'Live preview',
            'crumb' => 'Your website',
            'pages' => $pages,
            'start' => $start,
        ]);
    }
}

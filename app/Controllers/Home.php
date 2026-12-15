<?php

namespace App\Controllers;

use App\Models\GalleryModel;
use App\Models\ProgramModel;

class Home extends BaseController
{
    public function index(): string
    {
        $programs = model(ProgramModel::class);

        return view('site/home', [
            'upcoming' => $programs->upcoming(3),
            'past'     => $programs->past(4),
            'photos'   => model(GalleryModel::class)->published(null, 7),
            'meta'     => [
                'canonical' => site_url('/'),
                'home'      => true,
            ],
        ]);
    }
}

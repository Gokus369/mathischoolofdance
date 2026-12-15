<?php

namespace App\Controllers\Admin;

use App\Models\EnquiryModel;
use App\Models\GalleryModel;
use App\Models\ProgramModel;
use App\Models\RegistrationModel;

class Dashboard extends AdminController
{
    public function index(): string
    {
        $programs = model(ProgramModel::class);

        return $this->render('dashboard', [
            'title'     => 'Dashboard',
            'counts'    => $programs->counts(),
            'next'      => $programs->upcoming(5),
            'enquiries' => model(EnquiryModel::class)->orderBy('id', 'DESC')->findAll(5),
            'photos'    => model(GalleryModel::class)->orderBy('id', 'DESC')->findAll(6),
            'photoCount'=> model(GalleryModel::class)->countAllResults(),
            'enqTotal'  => model(EnquiryModel::class)->countAllResults(),
            'regs'      => model(RegistrationModel::class)->orderBy('id', 'DESC')->findAll(5),
            'regTotal'  => model(RegistrationModel::class)->countAllResults(),
        ]);
    }
}

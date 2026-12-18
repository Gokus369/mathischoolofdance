<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EnquiryModel;
use App\Models\RegistrationModel;
use App\Models\ReviewModel;
use App\Models\SiteContentModel;

/** Shared bits for every admin screen. */
abstract class AdminController extends BaseController
{
    protected function render(string $view, array $data = []): string
    {
        $data['unread']    = model(EnquiryModel::class)->unreadCount();
        $data['newRegs']   = model(RegistrationModel::class)->newCount();
        $data['newReviews'] = model(ReviewModel::class)->pendingCount();
        $data['cmsPending'] = model(SiteContentModel::class)->pendingCount();
        $data['adminName'] = session('admin_name');

        return view('admin/' . $view, $data);
    }

    protected function back(string $path, string $msg, string $type = 'ok')
    {
        return redirect()->to(site_url('admin/' . ltrim($path, '/')))->with('flash', [$type, $msg]);
    }

    /** Image rules for an optional or required upload field. */
    protected function imageRules(string $field, bool $required = false, int $maxKb = 15360): string
    {
        return ($required ? "uploaded[{$field}]|" : '')
            . "is_image[{$field}]|mime_in[{$field},image/jpeg,image/jpg,image/pjpeg,image/png,image/webp]|max_size[{$field},{$maxKb}]";
    }
}

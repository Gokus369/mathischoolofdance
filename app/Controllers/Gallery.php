<?php

namespace App\Controllers;

use App\Models\GalleryModel;

class Gallery extends BaseController
{
    public function index(): string
    {
        $model = model(GalleryModel::class);
        $cats  = $model->usedCategories();
        $cat   = $this->request->getGet('c');
        $cat   = in_array($cat, $cats, true) ? $cat : null;

        return view('site/gallery', [
            'cats'   => $cats,
            'cat'    => $cat,
            'photos' => $model->published($cat),
            'meta'   => [
                'title'       => ($cat ? $cat . ' · ' : '') . 'Gallery | ' . setting('school_name'),
                'description' => 'Photos from performances, classes, workshops and productions at ' . setting('school_name') . '.',
                'canonical'   => site_url('gallery') . ($cat ? '?c=' . rawurlencode($cat) : ''),
            ],
        ]);
    }
}

<?php

namespace App\Database\Seeds;

use App\Models\GalleryModel;
use CodeIgniter\Database\Seeder;

/** Starter gallery made from stills of the dance film (only when the gallery is empty). */
class GallerySeeder extends Seeder
{
    public function run()
    {
        $model = model(GalleryModel::class);
        if ($model->countAllResults() > 0) {
            echo "Gallery already has photos, skipped.\n";

            return;
        }

        $picks = [
            [40,  'desktop', 'Salangai — the first bells',  'Performances'],
            [95,  'mobile',  'Aaharya',                     'Performances'],
            [150, 'desktop', 'Abhinaya — the face speaks',  'Performances'],
            [210, 'mobile',  'Nritta in motion',            'Performances'],
            [250, 'desktop', 'Line and rhythm',             'Classes'],
            [300, 'mobile',  'Araimandi',                   'Classes'],
            [330, 'desktop', 'The final pose',              'Performances'],
            [180, 'mobile',  'Mudra study',                 'Classes'],
        ];

        $dir = FCPATH . 'uploads/gallery/';
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $image = service('image', 'gd');
        $order = 1;

        foreach ($picks as [$n, $set, $title, $cat]) {
            $src = FCPATH . sprintf('frames/%s/frame_%04d.jpg', $set, $n);
            if (! is_file($src)) {
                continue;
            }
            $base = sprintf('seed-%s-%04d', $set, $n);
            copy($src, $dir . $base . '.jpg');
            [$w, $h] = getimagesize($dir . $base . '.jpg');
            $tw = min(640, $w);
            $image->withFile($dir . $base . '.jpg')
                ->resize($tw, (int) round($h * $tw / $w), true, 'width')
                ->save($dir . $base . '-thumb.jpg', 78);

            $model->insert([
                'title'        => $title,
                'category'     => $cat,
                'image'        => 'gallery/' . $base . '.jpg',
                'thumb'        => 'gallery/' . $base . '-thumb.jpg',
                'width'        => $w,
                'height'       => $h,
                'sort_order'   => $order++,
                'is_published' => 1,
            ]);
        }
        echo ($order - 1) . " starter photo(s) added.\n";
    }
}

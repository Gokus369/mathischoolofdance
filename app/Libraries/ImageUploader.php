<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;
use RuntimeException;

/**
 * Saves an uploaded photo as a web-sized JPEG plus a thumbnail.
 * Files go to public/uploads/<folder>/ and the returned paths are relative to public/uploads.
 */
class ImageUploader
{
    public function __construct(private int $maxWidth = 1920, private int $thumbWidth = 640)
    {
    }

    /** @return array{image:string, thumb:string, width:int, height:int} */
    public function save(UploadedFile $file, string $folder): array
    {
        if (! $file->isValid() || $file->hasMoved()) {
            throw new RuntimeException($file->getErrorString());
        }

        $dir = FCPATH . 'uploads/' . $folder . '/';
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $base  = date('Ymd') . '-' . bin2hex(random_bytes(6));
        $tmp   = $file->getTempName();
        [$w, $h] = getimagesize($tmp) ?: [0, 0];

        $image = service('image', 'gd');

        // main image (never upscaled)
        $image->withFile($tmp)->reorient();
        if ($w > $this->maxWidth) {
            $image->resize($this->maxWidth, (int) round($h * $this->maxWidth / $w), true, 'width');
        }
        $image->convert(IMAGETYPE_JPEG)->save($dir . $base . '.jpg', 82);
        [$fw, $fh] = getimagesize($dir . $base . '.jpg');

        // thumbnail
        $image->withFile($dir . $base . '.jpg');
        $tw = min($this->thumbWidth, $fw);
        $image->resize($tw, (int) round($fh * $tw / $fw), true, 'width')->save($dir . $base . '-thumb.jpg', 78);

        return [
            'image'  => $folder . '/' . $base . '.jpg',
            'thumb'  => $folder . '/' . $base . '-thumb.jpg',
            'width'  => $fw,
            'height' => $fh,
        ];
    }

    public static function delete(?string ...$paths): void
    {
        foreach ($paths as $p) {
            if ($p && is_file($f = FCPATH . 'uploads/' . $p) && str_starts_with(realpath($f), realpath(FCPATH . 'uploads'))) {
                @unlink($f);
            }
        }
    }
}

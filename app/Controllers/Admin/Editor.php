<?php

namespace App\Controllers\Admin;

use App\Models\ProgramModel;
use App\Models\SiteContentModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Edit website: every text and photo on the public pages, with the live page alongside.
 * Changes are saved as drafts (only admins see them in the editor) and go live on Publish.
 */
class Editor extends AdminController
{
    private const KEY = '/^[a-z0-9_.\-]{1,120}$/';

    public function index(): string
    {
        $pages = [
            '/'                        => 'Home',
            'programs'                 => 'Programs',
            'gallery'                  => 'Gallery',
            'register'                 => 'Class registration',
        ];
        foreach (model(ProgramModel::class)->where('is_published', 1)->orderBy('start_date', 'DESC')->findAll(12) as $p) {
            $pages['programs/' . $p['slug']] = 'Program: ' . $p['title'];
        }
        $start = (string) $this->request->getGet('page');
        if (! isset($pages[$start])) {
            $start = '/';
        }

        return $this->render('editor', [
            'title'   => 'Edit website',
            'crumb'   => 'Your website',
            'pages'   => $pages,
            'start'   => $start,
            'pending' => model(SiteContentModel::class)->pendingCount(),
        ]);
    }

    /** The old Live preview page now lives here. */
    public function legacy(): RedirectResponse
    {
        return redirect()->to(site_url('admin/editor'));
    }

    /** Save changed text as drafts. Body: {"fields": {"about.title": "Rooted in *tradition*", ...}} */
    public function save(): ResponseInterface
    {
        $in     = $this->request->getJSON(true) ?? [];
        $fields = [];
        foreach ((array) ($in['fields'] ?? []) as $key => $text) {
            if (! is_string($key) || ! preg_match(self::KEY, $key) || ! is_string($text) || mb_strlen($text) > 20000) {
                return $this->reply(['error' => 'Some text could not be saved. Please reload the editor and try again.'], 422);
            }
            $fields[$key] = str_replace("\r\n", "\n", $text);
        }
        $m = model(SiteContentModel::class);
        $m->saveDrafts($fields);

        return $this->reply(['saved' => count($fields), 'pending' => $m->pendingCount()]);
    }

    /** Upload a replacement photo for one key; it is stored as a draft straight away. */
    public function upload(): ResponseInterface
    {
        $key  = (string) $this->request->getPost('key');
        $file = $this->request->getFile('photo');
        if (! preg_match(self::KEY, $key)) {
            return $this->reply(['error' => 'Unknown photo.'], 422);
        }
        if (! $file || ! $file->isValid()) {
            return $this->reply(['error' => 'The photo did not upload. Please try again.'], 422);
        }
        if (! in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return $this->reply(['error' => 'Please choose a JPG, PNG or WebP photo.'], 422);
        }
        if ($file->getSize() > 15 * 1024 * 1024) {
            return $this->reply(['error' => 'That photo is over 15 MB. Please choose a smaller one.'], 422);
        }

        $dir = FCPATH . 'uploads/content/';
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $name = preg_replace('/[^a-z0-9]+/', '-', $key) . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(3)) . '.jpg';
        try {
            // large enough for a full-screen picture, small enough to load quickly
            $img = service('image', 'gd')->withFile($file->getTempName())->reorient();
            [$w, $h] = getimagesize($file->getTempName());
            if (max($w, $h) > 2400) {
                $img->resize(2400, 2400, true, $w >= $h ? 'width' : 'height');
            }
            $img->convert(IMAGETYPE_JPEG)->save($dir . $name, 84);
        } catch (\Throwable $e) {
            log_message('error', 'Editor upload: ' . $e->getMessage());

            return $this->reply(['error' => 'That photo could not be read. Please try a different file.'], 422);
        }

        $value = 'uploads/content/' . $name;
        $m     = model(SiteContentModel::class);
        $m->saveDrafts([$key => $value]);

        return $this->reply(['value' => $value, 'url' => base_url($value), 'pending' => $m->pendingCount()]);
    }

    /** Put a photo back to the original one. */
    public function resetPhoto(): ResponseInterface
    {
        $key = (string) $this->request->getPost('key');
        $def = (string) $this->request->getPost('default');
        $rel = ltrim(str_replace(rtrim(base_url(), '/'), '', $def), '/');
        if (! preg_match(self::KEY, $key) || $rel === '' || str_contains($rel, '..') || ! is_file(FCPATH . $rel)) {
            return $this->reply(['error' => 'Could not reset that photo.'], 422);
        }
        $m = model(SiteContentModel::class);
        $m->saveDrafts([$key => $rel]);

        return $this->reply(['value' => $rel, 'url' => base_url($rel), 'pending' => $m->pendingCount()]);
    }

    public function publish(): ResponseInterface
    {
        $n = model(SiteContentModel::class)->publish();

        return $this->reply(['published' => $n, 'pending' => 0]);
    }

    public function discard(): ResponseInterface
    {
        $n = model(SiteContentModel::class)->discard();

        return $this->reply(['discarded' => $n, 'pending' => 0]);
    }

    /** JSON reply carrying the next CSRF token (it changes after every POST). */
    private function reply(array $data, int $status = 200): ResponseInterface
    {
        $data['csrf'] = csrf_hash();

        return $this->response->setStatusCode($status)->setJSON($data);
    }
}

<?php

namespace App\Controllers\Admin;

use App\Libraries\ImageUploader;
use App\Models\GalleryModel;
use App\Models\ProgramModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Throwable;

class Gallery extends AdminController
{
    public function index(): string
    {
        $model = model(GalleryModel::class);
        $cat   = $this->request->getGet('c');
        $cat   = in_array($cat, GalleryModel::CATEGORIES, true) ? $cat : null;
        if ($cat) {
            $model->where('category', $cat);
        }

        return $this->render('gallery/index', [
            'title'    => 'Gallery',
            'cat'      => $cat,
            'photos'   => $model->orderBy('sort_order', 'ASC')->orderBy('id', 'DESC')->findAll(),
            'programs' => $this->programOptions(),
        ]);
    }

    public function upload()
    {
        $rules = [
            'photos'     => ['label' => 'Photos', 'rules' => $this->imageRules('photos', true)],
            'category'   => ['label' => 'Category', 'rules' => 'required|in_list[' . implode(',', GalleryModel::CATEGORIES) . ']'],
            'program_id' => ['label' => 'Program', 'rules' => 'permit_empty|is_natural_no_zero|is_not_unique[programs.id]'],
            'title'      => ['label' => 'Title', 'rules' => 'permit_empty|max_length[160]'],
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model    = model(GalleryModel::class);
        $uploader = new ImageUploader(1920, 640);
        $order    = $model->nextSortOrder();
        $added    = 0;
        $failed   = [];

        foreach ($this->request->getFileMultiple('photos') ?? [] as $file) {
            if (! $file->isValid()) {
                continue;
            }

            try {
                $saved = $uploader->save($file, 'gallery');
                $model->insert($saved + [
                    'title'        => trim((string) $this->request->getPost('title')) ?: null,
                    'category'     => $this->request->getPost('category'),
                    'program_id'   => $this->request->getPost('program_id') ?: null,
                    'sort_order'   => $order++,
                    'is_published' => 1,
                ]);
                $added++;
            } catch (Throwable $e) {
                log_message('error', 'Gallery upload failed: ' . $e->getMessage());
                $failed[] = $file->getClientName();
            }
        }

        $msg = $added . ' photo' . ($added === 1 ? '' : 's') . ' added.';
        if ($failed) {
            $msg .= ' Could not process: ' . esc(implode(', ', $failed)) . '.';
        }

        return $this->back('gallery', $msg, $failed ? 'warn' : 'ok');
    }

    public function edit(int $id): string
    {
        return $this->render('gallery/edit', ['title' => 'Edit photo', 'g' => $this->find($id), 'programs' => $this->programOptions()]);
    }

    public function update(int $id)
    {
        $this->find($id);
        $rules = [
            'title'      => 'permit_empty|max_length[160]',
            'caption'    => 'permit_empty|max_length[500]',
            'category'   => 'required|in_list[' . implode(',', GalleryModel::CATEGORIES) . ']',
            'program_id' => 'permit_empty|is_natural_no_zero|is_not_unique[programs.id]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $in = $this->validator->getValidated();

        model(GalleryModel::class)->update($id, [
            'title'        => trim((string) ($in['title'] ?? '')) ?: null,
            'caption'      => trim((string) ($in['caption'] ?? '')) ?: null,
            'category'     => $in['category'],
            'program_id'   => ($in['program_id'] ?? '') ?: null,
            'is_published' => $this->request->getPost('is_published') ? 1 : 0,
        ]);

        return $this->back('gallery', 'Photo updated.');
    }

    public function delete(int $id)
    {
        $g = $this->find($id);
        model(GalleryModel::class)->delete($id);
        ImageUploader::delete($g['image'], $g['thumb']);

        return $this->back('gallery', 'Photo deleted.');
    }

    /** Drag-and-drop order from admin.js: ids in their new order. */
    public function sort()
    {
        $ids = array_values(array_filter(array_map('intval', (array) $this->request->getPost('ids'))));
        $db  = db_connect();
        $db->transStart();
        foreach ($ids as $i => $id) {
            $db->table('gallery_items')->where('id', $id)->update(['sort_order' => $i + 1]);
        }
        $db->transComplete();

        return $this->response->setJSON(['ok' => $db->transStatus(), 'csrf' => csrf_hash()]);
    }

    private function find(int $id): array
    {
        $g = model(GalleryModel::class)->find($id);
        if (! $g) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $g;
    }

    private function programOptions(): array
    {
        return model(ProgramModel::class)->select('id, title, start_date')->orderBy('start_date', 'DESC')->findAll();
    }
}

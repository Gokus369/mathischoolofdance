<?php

namespace App\Controllers\Admin;

use App\Libraries\ImageUploader;
use App\Models\ProgramModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Programs extends AdminController
{
    private const TABS = ['upcoming', 'past', 'drafts', 'all'];

    public function index(): string
    {
        $model = model(ProgramModel::class);
        $tab   = $this->request->getGet('tab');
        $tab   = in_array($tab, self::TABS, true) ? $tab : 'upcoming';

        return $this->render('programs/index', [
            'title'    => 'Programs',
            'tab'      => $tab,
            'counts'   => $model->counts(),
            'programs' => $model->forAdmin($tab),
        ]);
    }

    public function create(): string
    {
        return $this->render('programs/form', [
            'title' => 'New program',
            'p'     => ['id' => null, 'title' => '', 'category' => 'Performance', 'summary' => '', 'description' => '', 'venue' => '',
                'city' => '', 'start_date' => '', 'end_date' => '', 'start_time' => '', 'poster' => null, 'booking_url' => '', 'is_published' => 1, 'is_featured' => 0, 'slug' => ''],
        ]);
    }

    public function store()
    {
        return $this->save(null);
    }

    public function edit(int $id): string
    {
        return $this->render('programs/form', ['title' => 'Edit program', 'p' => $this->find($id)]);
    }

    public function update(int $id)
    {
        return $this->save($this->find($id));
    }

    public function delete(int $id)
    {
        $p = $this->find($id);
        model(ProgramModel::class)->delete($id);
        ImageUploader::delete($p['poster'], $this->thumbOf($p['poster']));

        return $this->back('programs', '“' . esc($p['title']) . '” was deleted.');
    }

    private function save(?array $existing)
    {
        $rules = [
            'title'       => ['label' => 'Title', 'rules' => 'required|max_length[160]'],
            'category'    => ['label' => 'Type', 'rules' => 'required|in_list[' . implode(',', ProgramModel::CATEGORIES) . ']'],
            'start_date'  => ['label' => 'Date', 'rules' => 'required|valid_date[Y-m-d]'],
            'end_date'    => ['label' => 'End date', 'rules' => 'permit_empty|valid_date[Y-m-d]'],
            'start_time'  => ['label' => 'Time', 'rules' => 'permit_empty|max_length[40]'],
            'venue'       => ['label' => 'Venue', 'rules' => 'permit_empty|max_length[160]'],
            'city'        => ['label' => 'City', 'rules' => 'permit_empty|max_length[120]'],
            'summary'     => ['label' => 'Short summary', 'rules' => 'permit_empty|max_length[300]'],
            'description' => ['label' => 'Description', 'rules' => 'permit_empty|max_length[20000]'],
            'booking_url' => ['label' => 'Booking link', 'rules' => 'permit_empty|valid_url_strict[https,http]|max_length[255]'],
        ];
        $upload = $this->request->getFile('poster');
        if ($upload && $upload->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['poster'] = ['label' => 'Poster', 'rules' => $this->imageRules('poster')];
        }
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $in  = $this->validator->getValidated();
        $end = $in['end_date'] ?? '';
        if ($end !== '' && $end < $in['start_date']) {
            return redirect()->back()->withInput()->with('errors', ['end_date' => 'The end date can’t be before the start date.']);
        }

        $model = model(ProgramModel::class);
        $data  = [
            'title'        => trim($in['title']),
            'category'     => $in['category'],
            'start_date'   => $in['start_date'],
            'end_date'     => ($end !== '' && $end !== $in['start_date']) ? $end : null,
            'start_time'   => trim((string) ($in['start_time'] ?? '')) ?: null,
            'venue'        => trim((string) ($in['venue'] ?? '')) ?: null,
            'city'         => trim((string) ($in['city'] ?? '')) ?: null,
            'summary'      => trim((string) ($in['summary'] ?? '')) ?: null,
            'description'  => trim((string) ($in['description'] ?? '')) ?: null,
            'booking_url'  => trim((string) ($in['booking_url'] ?? '')) ?: null,
            'is_published' => $this->request->getPost('is_published') ? 1 : 0,
            'is_featured'  => $this->request->getPost('is_featured') ? 1 : 0,
        ];

        $slugIn       = trim((string) $this->request->getPost('slug'));
        $data['slug'] = $model->uniqueSlug($slugIn !== '' ? $slugIn : $data['title'], $existing['id'] ?? null);

        $oldPoster = $existing['poster'] ?? null;
        $file      = $this->request->getFile('poster');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $saved          = (new ImageUploader(1600, 640))->save($file, 'programs');
            $data['poster'] = $saved['image'];
        } elseif ($this->request->getPost('remove_poster')) {
            $data['poster'] = null;
        }

        if ($existing) {
            $model->update($existing['id'], $data);
            $id = $existing['id'];
        } else {
            $id = $model->insert($data);
        }

        if (array_key_exists('poster', $data) && $oldPoster && $oldPoster !== $data['poster']) {
            ImageUploader::delete($oldPoster, $this->thumbOf($oldPoster));
        }

        $msg = $existing ? 'Program saved.' : 'Program created.';
        if ($data['is_published']) {
            $msg .= ' <a href="' . site_url('programs/' . $data['slug']) . '" target="_blank" rel="noopener">View on site ↗</a>';
        }

        return $this->back('programs/' . $id . '/edit', $msg);
    }

    private function find(int $id): array
    {
        $p = model(ProgramModel::class)->find($id);
        if (! $p) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $p;
    }

    private function thumbOf(?string $path): ?string
    {
        return $path ? preg_replace('/\.jpg$/', '-thumb.jpg', $path) : null;
    }
}

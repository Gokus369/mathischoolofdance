<?php

namespace App\Controllers\Admin;

use App\Models\ReviewModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Reviews extends AdminController
{
    public function index(): string
    {
        $model = model(ReviewModel::class);
        $tab   = in_array($this->request->getGet('tab'), ['pending', 'published', 'all'], true) ? $this->request->getGet('tab') : 'pending';
        $counts = [
            'pending'   => model(ReviewModel::class)->where('is_published', 0)->countAllResults(),
            'published' => model(ReviewModel::class)->where('is_published', 1)->countAllResults(),
            'all'       => model(ReviewModel::class)->countAllResults(),
        ];
        if ($tab === 'all' && $counts['pending'] === 0 && ! $this->request->getGet('tab')) {
            $tab = 'published';
        }
        if ($tab !== 'all') {
            $model->where('is_published', $tab === 'published' ? 1 : 0);
        }

        return $this->render('reviews/index', [
            'title'   => 'Reviews',
            'tab'     => $tab,
            'counts'  => $counts,
            'reviews' => $model->orderBy('id', 'DESC')->paginate(25),
            'pager'   => $model->pager,
        ]);
    }

    public function create(): string
    {
        return $this->render('reviews/form', [
            'title' => 'Add a review',
            'crumb' => '<a href="' . site_url('admin/reviews') . '">Reviews</a>',
            'r'     => ['id' => null, 'source' => 'google', 'rating' => 5, 'review_date' => date('Y-m-d'), 'is_published' => 1, 'is_featured' => 0],
        ]);
    }

    public function store()
    {
        if (! $data = $this->validated()) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        model(ReviewModel::class)->insert($data);

        return $this->back('reviews?tab=' . ($data['is_published'] ? 'published' : 'pending'), 'Review added.');
    }

    public function edit(int $id): string
    {
        $r = $this->find($id);

        return $this->render('reviews/form', [
            'title' => 'Review from ' . $r['name'],
            'crumb' => '<a href="' . site_url('admin/reviews') . '">Reviews</a>',
            'r'     => $r,
        ]);
    }

    public function update(int $id)
    {
        $this->find($id);
        if (! $data = $this->validated()) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        model(ReviewModel::class)->update($id, $data);

        return $this->back('reviews?tab=' . ($data['is_published'] ? 'published' : 'pending'), 'Review saved.');
    }

    public function toggle(int $id)
    {
        $r = $this->find($id);
        model(ReviewModel::class)->update($id, ['is_published' => $r['is_published'] ? 0 : 1]);

        return $this->back('reviews?tab=' . ($r['is_published'] ? 'published' : 'pending'), $r['is_published'] ? 'Review hidden from the website.' : 'Review is now on the website.');
    }

    public function delete(int $id)
    {
        $this->find($id);
        model(ReviewModel::class)->delete($id);

        return $this->back('reviews', 'Review deleted.');
    }

    private function validated(): ?array
    {
        $rules = [
            'name'        => 'required|min_length[2]|max_length[80]',
            'relation'    => 'permit_empty|max_length[60]',
            'rating'      => 'required|in_list[1,2,3,4,5]',
            'body'        => 'required|min_length[3]|max_length[2000]',
            'source'      => 'required|in_list[' . implode(',', array_keys(ReviewModel::SOURCES)) . ']',
            'review_date' => 'permit_empty|valid_date[Y-m-d]',
        ];
        if (! $this->validate($rules)) {
            return null;
        }
        $d = $this->validator->getValidated();

        return [
            'name'         => trim((string) $d['name']),
            'relation'     => trim((string) ($d['relation'] ?? '')) ?: null,
            'rating'       => (int) $d['rating'],
            'body'         => trim((string) $d['body']),
            'source'       => $d['source'],
            'review_date'  => ($d['review_date'] ?? '') ?: date('Y-m-d'),
            'is_published' => $this->request->getPost('is_published') ? 1 : 0,
            'is_featured'  => $this->request->getPost('is_featured') ? 1 : 0,
        ];
    }

    private function find(int $id): array
    {
        $r = model(ReviewModel::class)->find($id);
        if (! $r) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $r;
    }
}

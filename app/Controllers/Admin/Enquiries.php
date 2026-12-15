<?php

namespace App\Controllers\Admin;

use App\Models\EnquiryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Enquiries extends AdminController
{
    public function index(): string
    {
        $model  = model(EnquiryModel::class);
        $filter = $this->request->getGet('show') === 'unread' ? 'unread' : 'all';
        if ($filter === 'unread') {
            $model->where('is_read', 0);
        }

        return $this->render('enquiries/index', [
            'title'     => 'Enquiries',
            'filter'    => $filter,
            'enquiries' => $model->orderBy('id', 'DESC')->paginate(25),
            'pager'     => $model->pager,
        ]);
    }

    public function show(int $id): string
    {
        $e = $this->find($id);
        if (! $e['is_read']) {
            model(EnquiryModel::class)->update($id, ['is_read' => 1]);
            $e['is_read'] = 1;
        }

        return $this->render('enquiries/show', ['title' => 'Enquiry from ' . $e['name'], 'e' => $e]);
    }

    public function toggle(int $id)
    {
        $e = $this->find($id);
        model(EnquiryModel::class)->update($id, ['is_read' => $e['is_read'] ? 0 : 1]);

        return $this->back('enquiries', $e['is_read'] ? 'Marked as unread.' : 'Marked as read.');
    }

    public function delete(int $id)
    {
        $this->find($id);
        model(EnquiryModel::class)->delete($id);

        return $this->back('enquiries', 'Enquiry deleted.');
    }

    private function find(int $id): array
    {
        $e = model(EnquiryModel::class)->find($id);
        if (! $e) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $e;
    }
}

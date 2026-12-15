<?php

namespace App\Controllers\Admin;

use App\Models\RegistrationModel as R;
use CodeIgniter\Exceptions\PageNotFoundException;

class Registrations extends AdminController
{
    public function index(): string
    {
        [$status, $class] = $this->filters();
        $counts = model(R::class)->statusCounts(); // before filters are added to the shared model
        $model  = $this->filtered($status, $class);

        return $this->render('registrations/index', [
            'title'         => 'Registrations',
            'status'        => $status,
            'class'         => $class,
            'statusCounts'  => $counts,
            'registrations' => $model->orderBy('id', 'DESC')->paginate(25),
            'pager'         => $model->pager,
        ]);
    }

    public function show(int $id): string
    {
        $r = $this->find($id);

        return $this->render('registrations/show', ['title' => 'Registration: ' . $r['student_name'], 'r' => $r]);
    }

    public function update(int $id)
    {
        $this->find($id);
        $rules = [
            'status'      => 'required|in_list[' . implode(',', array_keys(R::STATUSES)) . ']',
            'admin_notes' => 'permit_empty|max_length[5000]',
        ];
        if (! $this->validate($rules)) {
            return $this->back('registrations/' . $id, implode(' ', $this->validator->getErrors()), 'error');
        }
        $d = $this->validator->getValidated();
        model(R::class)->update($id, [
            'status'      => $d['status'],
            'admin_notes' => trim((string) ($d['admin_notes'] ?? '')) ?: null,
        ]);

        return $this->back('registrations/' . $id, 'Registration updated.');
    }

    public function delete(int $id)
    {
        $r = $this->find($id);
        model(R::class)->delete($id);

        return $this->back('registrations', 'Registration from ' . $r['student_name'] . ' deleted.');
    }

    /** Download the current list (respecting filters) as a CSV for Excel / Google Sheets. */
    public function export()
    {
        [$status, $class] = $this->filters();
        $rows = $this->filtered($status, $class)->orderBy('id', 'ASC')->findAll();

        $out = fopen('php://temp', 'r+');
        fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows names correctly
        fputcsv($out, ['Received', 'Status', 'Class', 'Level', 'Attend', 'Student', 'Date of birth', 'Age', 'Parent / guardian', 'Email', 'Phone', 'Town / postcode', 'Preferred days', 'Preferred time', 'Heard from', 'Photo consent', 'Notes', 'Admin notes'], ',', '"', '');
        foreach ($rows as $r) {
            fputcsv($out, array_map([$this, 'csvSafe'], [
                $r['created_at'], R::STATUSES[$r['status']] ?? $r['status'], $r['class_name'], $r['level'], $r['format'],
                $r['student_name'], $r['date_of_birth'], R::age($r['date_of_birth']), $r['guardian_name'], $r['email'], $r['phone'],
                $r['location'], $r['preferred_days'], $r['preferred_time'], $r['heard_from'], $r['photo_consent'] ? 'Yes' : 'No',
                $r['notes'], $r['admin_notes'],
            ]), ',', '"', '');
        }
        rewind($out);
        $csv = stream_get_contents($out);
        fclose($out);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="registrations-' . date('Y-m-d') . '.csv"')
            ->setBody($csv);
    }

    /** Stop spreadsheet apps treating a cell as a formula. */
    private function csvSafe($v): string
    {
        $v = (string) $v;

        return $v !== '' && in_array($v[0], ['=', '+', '-', '@', "\t", "\r"], true) ? "'" . $v : $v;
    }

    /** @return array{0:string,1:string} [status, class] from the query string, validated */
    private function filters(): array
    {
        $status = (string) $this->request->getGet('status');
        $class  = (string) $this->request->getGet('class');

        return [
            array_key_exists($status, R::STATUSES) ? $status : '',
            in_array($class, R::CLASSES, true) ? $class : '',
        ];
    }

    private function filtered(string $status, string $class): R
    {
        $model = model(R::class);
        if ($status !== '') {
            $model->where('status', $status);
        }
        if ($class !== '') {
            $model->where('class_name', $class);
        }

        return $model;
    }

    private function find(int $id): array
    {
        $r = model(R::class)->find($id);
        if (! $r) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $r;
    }
}

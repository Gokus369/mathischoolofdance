<?php

namespace App\Controllers\Admin;

use App\Models\UserModel;

class Account extends AdminController
{
    public function index(): string
    {
        return $this->render('account', ['title' => 'Your account', 'u' => model(UserModel::class)->find(session('admin_id'))]);
    }

    public function save()
    {
        $id    = (int) session('admin_id');
        $users = model(UserModel::class);
        $user  = $users->find($id);

        $rules = [
            'name'             => 'required|max_length[120]',
            'email'            => "required|valid_email|max_length[160]|is_unique[users.email,id,{$id}]",
            'current_password' => ['label' => 'Current password', 'rules' => 'required'],
            'new_password'     => ['label' => 'New password', 'rules' => 'permit_empty|min_length[10]|max_length[200]'],
            'confirm_password' => ['label' => 'Confirm password', 'rules' => 'matches[new_password]'],
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        if (! password_verify((string) $this->request->getPost('current_password'), $user['password_hash'])) {
            return redirect()->back()->withInput()->with('errors', ['current_password' => 'Your current password is not correct.']);
        }

        $data = ['name' => trim($this->request->getPost('name')), 'email' => strtolower(trim($this->request->getPost('email')))];
        if ($new = (string) $this->request->getPost('new_password')) {
            $data['password_hash'] = password_hash($new, PASSWORD_DEFAULT);
        }
        $users->update($id, $data);
        session()->set('admin_name', $data['name']);

        return $this->back('account', isset($data['password_hash']) ? 'Account and password updated.' : 'Account updated.');
    }
}

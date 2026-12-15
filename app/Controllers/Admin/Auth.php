<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session('admin_id')) {
            return redirect()->to(site_url('admin'));
        }

        return view('admin/login');
    }

    public function attempt()
    {
        $key = 'login-' . md5($this->request->getIPAddress());
        if (! service('throttler')->check($key, 6, MINUTE * 15)) {
            return redirect()->back()->withInput()->with('error', 'Too many attempts. Please wait 15 minutes and try again.');
        }

        $email = strtolower(trim((string) $this->request->getPost('email')));
        $pass  = (string) $this->request->getPost('password');
        $user  = $email !== '' ? model(UserModel::class)->where('email', $email)->first() : null;

        // Always run password_verify so timing doesn't reveal whether the email exists.
        $ok = password_verify($pass, $user['password_hash'] ?? password_hash(random_bytes(12), PASSWORD_DEFAULT));

        if (! $user || ! $ok) {
            return redirect()->back()->withInput()->with('error', 'That email and password don’t match.');
        }

        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            model(UserModel::class)->update($user['id'], ['password_hash' => password_hash($pass, PASSWORD_DEFAULT)]);
        }
        model(UserModel::class)->update($user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);

        $return = session('admin_return');
        session()->regenerate(true);
        session()->set(['admin_id' => (int) $user['id'], 'admin_name' => $user['name']]);
        session()->remove('admin_return');

        $target = (is_string($return) && str_starts_with($return, site_url('admin'))) ? $return : site_url('admin');

        return redirect()->to($target);
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('admin/login'))->with('message', 'You have been signed out.');
    }
}

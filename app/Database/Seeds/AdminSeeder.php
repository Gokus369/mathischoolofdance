<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use CodeIgniter\Database\Seeder;

/** Creates (or resets) the admin login from admin.email / admin.password in .env. */
class AdminSeeder extends Seeder
{
    public function run()
    {
        $email = trim((string) env('admin.email'));
        $pass  = (string) env('admin.password');
        $name  = (string) (env('admin.name') ?: 'Admin');

        if ($email === '' || strlen($pass) < 10) {
            echo "Set admin.email and admin.password (10+ chars) in .env first.\n";

            return;
        }

        $users = model(UserModel::class);
        $row   = $users->where('email', $email)->first();
        $data  = ['name' => $name, 'email' => $email, 'password_hash' => password_hash($pass, PASSWORD_DEFAULT)];

        if ($row) {
            $users->update($row['id'], $data);
            echo "Admin {$email} updated.\n";
        } else {
            $users->insert($data);
            echo "Admin {$email} created.\n";
        }
    }
}

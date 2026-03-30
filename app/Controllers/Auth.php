<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function processLogin()
    {
        $userModel = new UserModel();

        $rules = [
            'username' => 'required',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Username dan password wajib diisi');
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $userModel->where('username', $username)->first();

        if ($user) {
            // 🔐 gunakan password_verify
            if (password_verify($password, $user['password'])) {

                session()->set([
                    'id_user'    => $user['id_user'],
                    'company_id' => $user['company_id'],
                    'username'   => $user['username'],
                    'logged_in'  => true,
                    'last_activity' => time() // 🔥 penting
                ]);

                return redirect()->to('/dashboard');
            }
        }

        return redirect()->back()->with('error', 'Login gagal');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}

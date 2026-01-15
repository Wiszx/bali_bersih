<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function attemptLogin()
    {
        $userModel = new \App\Models\UserModel();

        $login    = $this->request->getPost('login');
        $password = hash('sha256', $this->request->getPost('password'));

        $user = $userModel
            ->where('username', $login)
            ->orWhere('email', $login)
            ->first();

        if (!$user || $user['password'] !== $password) {
            return redirect()->back()->with('error', 'Pastikan Username/email dan password sudah benar');
        }

        if ($user) {
            session()->set([
                'id_user'   => $user['id_user'],
                'nama'      => $user['nama'],
                'role'      => $user['role'],
                'logged_in' => true
            ]);
            // 🔥 REDIRECT BERDASARKAN ROLE
            if ($user['role'] == 2) {
                return redirect()->to('/admin/dashboard'); // Admin
            } else {
                return redirect()->to('/dashboard'); // User
            }
        }

        return redirect()->to('/login')->with('success', 'Login berhasil');
    }


    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    public function saveRegister()
    {
        $userModel = new \App\Models\UserModel();

        $rules = [
            'username' => [
                'rules' => 'required|is_unique[users.username]',
                'label' => 'Username'
            ],
            'nama' => [
                'rules' => 'required',
                'label' => 'Nama lengkap'
            ],
            'telp' => [
                'rules' => 'required|is_unique[users.telp]',
                'label' => 'No WhatsApp'
            ],
            'email' => [
                'rules' => 'permit_empty|valid_email|is_unique[users.email]',
                'label' => 'Email'
            ],
            'password' => [
                'rules' => 'required|min_length[6]',
                'label' => 'Password'
            ],
            'confirm' => [
                'rules' => 'matches[password]',
                'label' => 'Konfirmasi password'
            ],
        ];


        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel->insert([
            'username' => $this->request->getPost('username'),
            'nama'     => $this->request->getPost('nama'),
            'telp'     => $this->request->getPost('telp'),
            'email'    => $this->request->getPost('email'),
            'PASSWORD' => hash('sha256', $this->request->getPost('password')),
            'ROLE'     => 1
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil');
    }
}

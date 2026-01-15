<?php

namespace App\Controllers;

use App\Models\UserModel;

class Profil extends BaseController
{
    public function __construct()
    {
        // Validasi user login
        if (!session('id_user')) {
            header('Location: ' . site_url('login'));
            exit;
        }
    }

    // 🔥 PROFIL USER
    public function index()
    {
        $userModel = new UserModel();
        
        $user = $userModel->find(session('id_user'));
        
        if (!$user) {
            return redirect()->to('/dashboard')->with('error', 'Data user tidak ditemukan');
        }
        
        return view('profil/index', [
            'user' => $user
        ]);
    }

    // 🔥 UPDATE PROFIL USER
    public function update()
    {
        $userModel = new UserModel();
        
        $id = session('id_user');
        
        // Validasi
        $rules = [
            'nama' => 'required|min_length[3]',
            'email' => 'required|valid_email',
            'telp' => 'permit_empty|numeric|min_length[10]|max_length[15]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $data = [
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'telp' => $this->request->getPost('telp')
        ];
        
        $updated = $userModel->update($id, $data);
        
        if ($updated) {
            // Update session nama
            session()->set('nama', $data['nama']);
            return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
        } else {
            return redirect()->back()->with('error', 'Gagal memperbarui profil');
        }
    }

    // 🔥 UPDATE PASSWORD USER
    public function updatePassword()
    {
        $userModel = new UserModel();
        
        $id = session('id_user');
        $user = $userModel->find($id);
        
        // Validasi
        $oldPassword = $this->request->getPost('old_password');
        $newPassword = $this->request->getPost('new_password');
        $confirmPassword = $this->request->getPost('confirm_password');
        
        // Cek password lama
        if (!password_verify($oldPassword, $user['password'])) {
            return redirect()->back()->with('error', 'Password lama salah!');
        }
        
        // Cek password baru minimal 6 karakter
        if (strlen($newPassword) < 6) {
            return redirect()->back()->with('error', 'Password baru minimal 6 karakter!');
        }
        
        // Cek konfirmasi password
        if ($newPassword !== $confirmPassword) {
            return redirect()->back()->with('error', 'Konfirmasi password tidak cocok!');
        }
        
        // Update password
        $updated = $userModel->update($id, [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);
        
        if ($updated) {
            return redirect()->back()->with('success', 'Password berhasil diubah!');
        } else {
            return redirect()->back()->with('error', 'Gagal mengubah password');
        }
    }
}

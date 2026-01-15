<?php

namespace App\Controllers;

use App\Models\LaporanModel;
use App\Models\FotoModel;
use App\Models\AlamatModel;
use App\Models\UserModel;
use App\Models\MasterModel;

class Admin extends BaseController
{
    public function __construct()
    {
        // 🔥 VALIDASI ADMIN dengan SweetAlert
        if (!session('id_user') || session('role') != 2) {
            session()->setFlashdata('error_admin', 'Akses ditolak! Anda bukan admin.');
            header('Location: ' . site_url('login'));
            exit;
        }
    }

    public function dashboard()
    {
        $laporanModel = new LaporanModel();
        $fotoModel = new FotoModel();
        $alamatModel = new AlamatModel();
        $userModel = new UserModel();
        $masterModel = new MasterModel();

        // 🔥 LAPORAN STATUS BARU (0)
        $laporanBaru = $laporanModel
            ->select('laporan.*, u.nama as nama_user, alamat.alamat, alamat.latitude, alamat.longitude')
            ->join('users u', 'u.id_user = laporan.id_user', 'left')
            ->join('alamat', 'alamat.id_alamat = laporan.id_alamat', 'left')
            ->where('laporan.status', 0)
            ->orderBy('laporan.created_at', 'DESC')
            ->findAll();

        // Ambil foto & kategori untuk laporan baru
        foreach ($laporanBaru as &$l) {
            $l['foto'] = $fotoModel->where('id_laporan', $l['id_laporan'])->findAll();

            $kategori = $masterModel
                ->where('code', 'KATEGORI_SAMPAH')
                ->where('code_val', $l['kategori_sampah'])
                ->first();
            $l['kategori'] = $kategori['description'] ?? 'Lainnya';
        }

        // 🔥 LAPORAN STATUS DIPROSES (1)
        $laporanProses = $laporanModel
            ->select('laporan.*, u.nama as nama_user, alamat.alamat, alamat.latitude, alamat.longitude')
            ->join('users u', 'u.id_user = laporan.id_user', 'left')
            ->join('alamat', 'alamat.id_alamat = laporan.id_alamat', 'left')
            ->where('laporan.status', 1)
            ->orderBy('laporan.created_at', 'DESC')
            ->findAll();

        // Ambil foto & kategori untuk laporan diproses
        foreach ($laporanProses as &$l) {
            $l['foto'] = $fotoModel->where('id_laporan', $l['id_laporan'])->findAll();

            $kategori = $masterModel
                ->where('code', 'KATEGORI_SAMPAH')
                ->where('code_val', $l['kategori_sampah'])
                ->first();
            $l['kategori'] = $kategori['description'] ?? 'Lainnya';
        }

        // 🔥 HITUNG LAPORAN SELESAI (2)
        $countSelesai = $laporanModel->where('status', 2)->countAllResults();

        return view('admin/dashboard', [
            'laporanBaru' => $laporanBaru,
            'laporanProses' => $laporanProses,
            'countSelesai' => $countSelesai
        ]);
    }

    // 🔥 PROSES LAPORAN (Status 0 → 1)
    public function prosesLaporan($id)
    {
        $laporanModel = new LaporanModel();

        $laporan = $laporanModel->find($id);

        if (!$laporan) {
            return redirect()->back()->with('error', 'Laporan tidak ditemukan');
        }

        $updated = $laporanModel->update($id, ['status' => 1]);

        if ($updated) {
            return redirect()->back()->with('success', 'Laporan berhasil diproses!');
        } else {
            return redirect()->back()->with('error', 'Gagal memproses laporan');
        }
    }

    // 🔥 SELESAIKAN LAPORAN (Status 1 → 2)
    public function selesaikanLaporan($id)
    {
        $laporanModel = new LaporanModel();

        $laporan = $laporanModel->find($id);

        if (!$laporan) {
            return redirect()->back()->with('error', 'Laporan tidak ditemukan');
        }

        $updated = $laporanModel->update($id, ['status' => 2]);

        if ($updated) {
            return redirect()->back()->with('success', 'Laporan berhasil diselesaikan!');
        } else {
            return redirect()->back()->with('error', 'Gagal menyelesaikan laporan');
        }
    }

    // 🔥 DETAIL LAPORAN (sementara)
    public function detailLaporan($id)
    {
        return redirect()->back()->with('info', 'Fitur detail laporan sedang dalam pengembangan');
    }

    // 🔥 KELOLA USER
    public function userList()
    {
        $userModel = new UserModel();
        $alamatModel = new AlamatModel();

        // Get all users (exclude admin sendiri & role admin lain)
        $users = $userModel
            ->select('users.*, COUNT(alamat.id_alamat) as jml_alamat')
            ->join('alamat', 'alamat.id_user = users.id_user', 'left')
            ->where('users.role', 1) // Hanya user biasa
            ->groupBy('users.id_user')
            ->orderBy('users.created_at', 'DESC')
            ->findAll();

        // Get alamat utama untuk setiap user
        foreach ($users as &$u) {
            $alamatUtama = $alamatModel
                ->where('id_user', $u['id_user'])
                ->where('status_utama', 1)
                ->first();

            $u['alamat_utama'] = $alamatUtama['alamat'] ?? '-';
            $u['latitude'] = $alamatUtama['latitude'] ?? null;
            $u['longitude'] = $alamatUtama['longitude'] ?? null;
        }

        return view('admin/user', [
            'users' => $users
        ]);
    }

    // 🔥 DETAIL USER
    public function userDetail($id)
    {
        $userModel = new UserModel();
        $alamatModel = new AlamatModel();
        $laporanModel = new LaporanModel();
        $fotoModel = new FotoModel();
        $masterModel = new MasterModel();

        // Get user data
        $user = $userModel->find($id);

        if (!$user) {
            return redirect()->to('admin/user')->with('error', 'User tidak ditemukan');
        }

        // Get all alamat user
        $alamat = $alamatModel
            ->where('id_user', $id)
            ->findAll();

        foreach ($alamat as &$a) {
            $a['fotos'] = $fotoModel->where('id_alamat', $a['id_alamat'])->findAll();
        }

        // Get all laporan user
        $laporan = $laporanModel
            ->select('laporan.*, alamat.alamat, alamat.latitude, alamat.longitude')
            ->join('alamat', 'alamat.id_alamat = laporan.id_alamat', 'left')
            ->where('laporan.id_user', $id)
            ->orderBy('laporan.created_at', 'DESC')
            ->findAll();

        // Get foto & kategori laporan
        foreach ($laporan as &$l) {
            $l['foto'] = $fotoModel->where('id_laporan', $l['id_laporan'])->findAll();

            $kategori = $masterModel
                ->where('code', 'KATEGORI_SAMPAH')
                ->where('code_val', $l['kategori_sampah'])
                ->first();
            $l['kategori'] = $kategori['description'] ?? 'Lainnya';
        }

        return view('admin/user_detail', [
            'user' => $user,
            'alamat' => $alamat,
            'laporan' => $laporan
        ]);
    }


    public function riwayat()
    {
        $laporanModel = new LaporanModel();
        $fotoModel = new FotoModel();
        $masterModel = new MasterModel();

        // 🔥 LAPORAN STATUS SELESAI (2)
        $laporanSelesai = $laporanModel
            ->select('laporan.*, u.nama as nama_user, alamat.alamat, alamat.latitude, alamat.longitude')
            ->join('users u', 'u.id_user = laporan.id_user', 'left')
            ->join('alamat', 'alamat.id_alamat = laporan.id_alamat', 'left')
            ->where('laporan.status', 2)
            ->orderBy('laporan.updated_at', 'DESC')
            ->findAll();

        // Ambil foto & kategori
        foreach ($laporanSelesai as &$l) {
            $l['foto'] = $fotoModel->where('id_laporan', $l['id_laporan'])->findAll();

            $kategori = $masterModel
                ->where('code', 'KATEGORI_SAMPAH')
                ->where('code_val', $l['kategori_sampah'])
                ->first();
            $l['kategori'] = $kategori['description'] ?? 'Lainnya';
        }

        return view('admin/riwayat', [
            'laporanSelesai' => $laporanSelesai
        ]);
    }

    // 🔥 PROFIL ADMIN
    public function profil()
    {
        $userModel = new UserModel();

        $admin = $userModel->find(session('id_user'));

        if (!$admin) {
            return redirect()->to('admin/dashboard')->with('error', 'Data admin tidak ditemukan');
        }

        return view('admin/profil', [
            'admin' => $admin
        ]);
    }

    // 🔥 UPDATE PROFIL ADMIN
    public function profilUpdate()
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

    // 🔥 UPDATE PASSWORD ADMIN
    public function profilUpdatePassword()
    {
        $userModel = new UserModel();

        $id = session('id_user');
        $admin = $userModel->find($id);

        // Validasi
        $oldPassword = $this->request->getPost('old_password');
        $newPassword = $this->request->getPost('new_password');
        $confirmPassword = $this->request->getPost('confirm_password');

        // Cek password lama
        if (!password_verify($oldPassword, $admin['password'])) {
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

    // 🔥 TAMBAH DI CLASS Admin (setelah profilUpdatePassword)

    // 🔥 METHOD INFORMASI (FIX: BACA FILE JSON CUSTOM)
    public function informasi()
    {
        // 1. Config default (dari App.php)
        $config = new \Config\App();
        $currentConfig = $config->informasiConfig ?? [];

        // 2. CEK JIKA ADA EDITAN ADMIN (File JSON)
        $jsonPath = WRITEPATH . 'informasi_custom.json';
        if (file_exists($jsonPath)) {
            $custom = json_decode(file_get_contents($jsonPath), true);
            if ($custom) {
                // Override jadwal & video dari JSON custom
                $currentConfig['jadwal'] = $custom['jadwal'];
                $currentConfig['pemilahan_video'] = $custom['video_url'];
            }
        }

        return view('admin/informasi', ['config' => $currentConfig]);
    }

    // 🔥 METHOD UPDATE (FIX: SIMPAN BENAR)
    public function informasiUpdate()
    {
        // 1. Ambil data form
        $jadwal = [];
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        foreach ($hariList as $hari) {
            $libur = $this->request->getPost("libur_$hari") == 'on';
            $jadwal[$hari] = [
                'jenis' => $libur ? 'Libur' : $this->request->getPost("jenis_$hari"),
                'pagi' => $libur ? '' : $this->request->getPost("pagi_$hari"),
                'sore' => $libur ? '' : $this->request->getPost("sore_$hari"),
                'libur' => $libur
            ];
        }

        $video_url = $this->request->getPost('video_url');

        // 2. Data Simpan
        $dataSimpan = [
            'jadwal' => $jadwal,
            'video_url' => $video_url
        ];

        // 3. Simpan JSON (WRITEPATH pasti bisa ditulis)
        $jsonPath = WRITEPATH . 'informasi_custom.json';
        if (file_put_contents($jsonPath, json_encode($dataSimpan, JSON_PRETTY_PRINT))) {
            return redirect()->to('/admin/informasi')->with('success', 'Informasi berhasil diupdate!');
        } else {
            return redirect()->back()->with('error', 'Gagal menyimpan data!');
        }
    }
} // Tutup Class Admin

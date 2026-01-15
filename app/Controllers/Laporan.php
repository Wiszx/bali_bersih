<?php

namespace App\Controllers;

use App\Models\AlamatModel;
use App\Models\LaporanModel;
use App\Models\FotoModel;
use App\Models\MasterModel;

class Laporan extends BaseController
{
    public function index()
    {
        $alamat = new AlamatModel();
        $master = new MasterModel();

        return view('laporan/index', [
            'alamat' => $alamat->where('id_user', session('id_user'))->findAll(),
            'kategori' => $master->where('code', 'KATEGORI_SAMPAH')->findAll()
        ]);
    }

    // 🔥 RIWAYAT LAPORAN USER
    public function riwayat()
    {
        $laporanModel = new LaporanModel();
        $fotoModel = new FotoModel();
        $alamatModel = new AlamatModel();
        $masterModel = new MasterModel();

        $userId = session('id_user');

        // Get semua laporan user
        $allLaporan = $laporanModel
            ->where('id_user', $userId)
            ->findAll();

        // Get laporan SELESAI saja (status = 2)
        $laporanSelesai = $laporanModel
            ->select('laporan.*, alamat.alamat, alamat.latitude, alamat.longitude')
            ->join('alamat', 'alamat.id_alamat = laporan.id_alamat', 'left')
            ->where('laporan.id_user', $userId)
            ->where('laporan.status', 2)
            ->orderBy('laporan.updated_at', 'DESC')
            ->findAll();

        // Ambil foto & kategori untuk setiap laporan
        foreach ($laporanSelesai as &$l) {
            $l['foto'] = $fotoModel->where('id_laporan', $l['id_laporan'])->findAll();

            $kategori = $masterModel
                ->where('code', 'KATEGORI_SAMPAH')
                ->where('code_val', $l['kategori_sampah'])
                ->first();
            $l['kategori'] = $kategori['description'] ?? 'Lainnya';
        }

        // Hitung statistik
        $stats = [
            'total' => count($allLaporan),
            'baru' => count(array_filter($allLaporan, fn($l) => $l['status'] == 0)),
            'diproses' => count(array_filter($allLaporan, fn($l) => $l['status'] == 1)),
            'selesai' => count(array_filter($allLaporan, fn($l) => $l['status'] == 2))
        ];

        return view('laporan/riwayat', [
            'laporan' => $laporanSelesai,
            'stats' => $stats
        ]);
    }


    public function simpan()
    {
        $laporanModel = new LaporanModel();
        $fotoModel = new FotoModel();

        if (!session('id_user')) {
            return redirect()->to('/login')->with('error', 'Silakan login dulu');
        }

        // Insert laporan
        $idLaporan = $laporanModel->insert([
            'id_user' => session('id_user'),
            'id_alamat' => $this->request->getPost('id_alamat'),
            'kategori_sampah' => $this->request->getPost('kategori_sampah'),
            'catatan' => $this->request->getPost('catatan'),
            'status' => 0
        ]);

        // 🔥 UPLOAD FOTO - FIX 3 FOTO
        $files = $this->request->getFileMultiple('foto');
        $uploaded = 0;
        $errors = [];

        if ($files && is_array($files)) {
            foreach ($files as $idx => $file) {
                // 🔥 BREAK di 3 (PENTING!)
                if ($uploaded >= 3) {
                    break;
                }

                // Skip invalid
                if (!$file->isValid()) {
                    $errors[] = "File $idx invalid (error: " . $file->getError() . ")";
                    continue;
                }

                // Skip no file
                if ($file->getError() === UPLOAD_ERR_NO_FILE) {
                    continue;
                }

                // Validasi mime
                $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!in_array($file->getMimeType(), $allowedTypes)) {
                    $errors[] = "File $idx bukan gambar";
                    continue;
                }

                // Generate nama & path
                $newName = $file->getRandomName();
                $uploadPath = FCPATH . 'uploads/laporan';

                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }

                // Move & insert
                if ($file->move($uploadPath, $newName)) {
                    $inserted = $fotoModel->insert([
                        'id_laporan' => $idLaporan,
                        'id_alamat'  => null,
                        'foto'       => $newName,
                    ]);

                    if ($inserted) {
                        $uploaded++;
                    } else {
                        $errors[] = "File $idx gagal insert DB";
                    }
                } else {
                    $errors[] = "File $idx gagal move";
                }
            }
        }

        // Debug errors (optional, comment jika tidak perlu)
        if (!empty($errors)) {
            log_message('error', 'Upload errors: ' . json_encode($errors));
        }

        return redirect()->to('/dashboard')->with('success', "Laporan berhasil dikirim dengan {$uploaded} foto!");
    }

    public function delete($id)
    {
        $laporanModel = new LaporanModel();
        $fotoModel = new FotoModel();

        // Cek ownership
        $laporan = $laporanModel->find($id);
        if (!$laporan || $laporan['id_user'] != session('id_user')) {
            return redirect()->back()->with('error', 'Laporan tidak ditemukan');
        }

        // Hapus file fisik foto
        $fotos = $fotoModel->where('id_laporan', $id)->findAll();
        foreach ($fotos as $f) {
            $path = FCPATH . 'uploads/laporan/' . $f['foto'];
            if (is_file($path)) {
                @unlink($path);
            }
        }

        // Hapus dari database
        $fotoModel->where('id_laporan', $id)->delete();
        $laporanModel->delete($id);

        return redirect()->to('/dashboard')->with('success', 'Laporan berhasil dihapus');
    }
}

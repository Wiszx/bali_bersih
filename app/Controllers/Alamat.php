<?php

namespace App\Controllers;

use App\Models\AlamatModel;
use App\Models\FotoModel;

class Alamat extends BaseController
{
    public function index()
    {
        $alamatModel = new AlamatModel();
        $fotoModel   = new FotoModel();

        $alamat = $alamatModel
            ->where('id_user', session('id_user'))
            ->orderBy('status_utama', 'ASC')
            ->findAll();

        foreach ($alamat as &$a) {
            $a['fotos'] = $fotoModel
                ->where('id_alamat', $a['id_alamat'])
                ->findAll();
        }

        $data['alamat'] = $alamat;

        return view('alamat/index', $data);
    }


    public function store()
    {
        $model = new AlamatModel();
        $fotoModel = new FotoModel();

        if (!session('id_user')) {
            return redirect()->to('/login')->with('error', 'Login dulu');
        }

        // Reset alamat utama lain
        if ($this->request->getPost('status_utama')) {
            $model->where('id_user', session('id_user'))
                ->set(['status_utama' => 0])
                ->update();
        }

        $dataAlamat = [
            'id_user'      => session('id_user'),
            'alamat'       => $this->request->getPost('alamat'),
            'latitude'     => $this->request->getPost('latitude'),
            'longitude'    => $this->request->getPost('longitude'),
            'maps_link'    => $this->request->getPost('maps_link'),
            'status_utama' => $this->request->getPost('status_utama') ? 1 : 0
        ];

        $idAlamat = $model->insert($dataAlamat);

        // 🔥 UPLOAD FOTO (MAX 3)
        $files = $this->request->getFileMultiple('foto');
        $uploaded = 0;

        if ($files && is_array($files)) {
            foreach ($files as $file) {
                // 🔥 BREAK jika sudah 3
                if ($uploaded >= 3) {
                    break;
                }

                // Skip jika invalid
                if (!$file->isValid() || $file->getError() === UPLOAD_ERR_NO_FILE) {
                    continue;
                }

                // Validasi mime type
                if (!in_array($file->getMimeType(), ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'])) {
                    continue;
                }

                $newName = $file->getRandomName();
                $uploadPath = FCPATH . 'uploads/alamat';

                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }

                if ($file->move($uploadPath, $newName)) {
                    $fotoModel->insert([
                        'id_laporan' => null,
                        'id_alamat'  => $idAlamat,
                        'foto'       => $newName,
                    ]);
                    $uploaded++;
                }
            }
        }

        return redirect()->back()->with('success', "Alamat berhasil ditambahkan dengan {$uploaded} foto");
    }




    public function delete($id)
    {
        $alamatModel = new AlamatModel();
        $fotoModel   = new FotoModel();

        $alamat = $alamatModel->find($id);
        if (!$alamat || $alamat['id_user'] != session('id_user')) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }

        // hapus file fisik foto
        $fotos = $fotoModel->where('id_alamat', $id)->findAll();
        foreach ($fotos as $f) {
            $path = FCPATH . 'uploads/alamat/' . $f['foto'];
            if (is_file($path)) {
                @unlink($path);
            }
        }
        $fotoModel->where('id_alamat', $id)->delete();
        $alamatModel->delete($id);

        return redirect()->back()->with('success', 'Alamat berhasil dihapus');
    }

    public function showDetail($id)
    {
        // sementara tampilkan alert atau redirect ke edit
        return redirect()->back()->with('success', 'Fungsi Lihat alamat ID: ' . $id);
    }
}

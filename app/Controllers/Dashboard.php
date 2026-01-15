<?php

namespace App\Controllers;

use App\Models\LaporanModel;
use App\Models\FotoModel;
use App\Models\AlamatModel;
use App\Models\MasterModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $laporanModel = new LaporanModel();
        $fotoModel = new FotoModel();
        $alamatModel = new AlamatModel();
        $masterModel = new MasterModel();

        $userId = session('id_user');

        // 🔥 LAPORAN STATUS BARU (0)
        $laporanBaru = $laporanModel
            ->select('laporan.*, alamat.alamat, alamat.latitude, alamat.longitude')
            ->join('alamat', 'alamat.id_alamat = laporan.id_alamat', 'left')
            ->where('laporan.id_user', $userId)
            ->where('laporan.status', 0)
            ->orderBy('laporan.created_at', 'DESC')
            ->findAll();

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
            ->select('laporan.*, alamat.alamat, alamat.latitude, alamat.longitude')
            ->join('alamat', 'alamat.id_alamat = laporan.id_alamat', 'left')
            ->where('laporan.id_user', $userId)
            ->where('laporan.status', 1)
            ->orderBy('laporan.created_at', 'DESC')
            ->findAll();

        foreach ($laporanProses as &$l) {
            $l['foto'] = $fotoModel->where('id_laporan', $l['id_laporan'])->findAll();
            
            $kategori = $masterModel
                ->where('code', 'KATEGORI_SAMPAH')
                ->where('code_val', $l['kategori_sampah'])
                ->first();
            $l['kategori'] = $kategori['description'] ?? 'Lainnya';
        }

        // 🔥 HITUNG LAPORAN SELESAI (2)
        $countSelesai = $laporanModel
            ->where('id_user', $userId)
            ->where('status', 2)
            ->countAllResults();

        return view('dashboard/index', [
            'laporanBaru' => $laporanBaru,
            'laporanProses' => $laporanProses,
            'countSelesai' => $countSelesai
        ]);
    }
}

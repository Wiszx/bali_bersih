<?php
namespace App\Controllers;

class TestDb extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        
        echo "<h1>🧪 TEST DATABASE BALI BERSIH</h1>";
        echo "<hr>";
        
        // Test koneksi
        if ($db) {
            echo "<span style='color:green'>✅ KONSI DATABASE OK</span><br>";
        } else {
            echo "<span style='color:red'>❌ GAGAL KONEKSI</span><br>";
            return;
        }
        
        // Test tabel
        echo "<h3>📊 DATA TABEL:</h3>";
        echo "Users: " . $db->table('users')->countAll() . "<br>";
        echo "Alamat: " . $db->table('alamat')->countAll() . "<br>";
        echo "Laporan: " . $db->table('laporan')->countAll() . "<br>";
        echo "Foto: " . $db->table('foto')->countAll() . "<br>";
        echo "Master: " . $db->table('master')->countAll() . "<br><br>";
        
        // Test admin user
        $admin = $db->table('users')->where('username', 'admin')->get()->getRowArray();
        if ($admin) {
            echo "<span style='color:blue'>👤 ADMIN OK:</span> " . $admin['username'] . " (" . $admin['nama'] . ")<br>";
        }
        
        // Test master data
        $status = $db->table('master')->where('CODE', 'STATUS_LAPORAN')->countAllResults();
        echo "Status Laporan: " . $status . " record<br>";
        echo "Kategori Sampah: " . $db->table('master')->where('CODE', 'KATEGORI_SAMPAH')->countAllResults() . " record<br>";
        
        echo "<hr>";
        echo "<small>Generated: " . date('Y-m-d H:i:s') . "</small>";
    }
}

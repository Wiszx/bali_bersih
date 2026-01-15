<?php
namespace App\Controllers;

class RoutesTest extends BaseController
{
    public function index()
    {
        echo "✅ AUTO ROUTING OK!<br>";
        echo "Akses: <a href='/testdb'>/testdb</a><br>";
        echo "Controller terdeteksi otomatis!";
    }
}

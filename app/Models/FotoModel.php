<?php

namespace App\Models;

use CodeIgniter\Model;
class FotoModel extends Model
{
    protected $table = 'foto';
    protected $primaryKey = 'id_foto';
    protected $allowedFields = ['id_laporan','id_alamat', 'foto'];
}

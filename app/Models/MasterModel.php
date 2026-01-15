<?php
namespace App\Models;

use CodeIgniter\Model;

class MasterModel extends Model
{
    protected $table = 'master';
    protected $primaryKey = 'id_master';
    
    public function getMaster($code)
    {
        return $this->where('code', $code)->findAll();
    }
}

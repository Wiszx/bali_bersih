<?php

namespace App\Models;

use CodeIgniter\Model;

class AlamatModel extends Model
{
    protected $table = 'alamat';
    protected $primaryKey = 'id_alamat';
    protected $allowedFields = [
        'id_user',
        'foto',
        'alamat',
        'latitude',
        'longitude',
        'maps_link',
        'status_utama'
    ];
    
}

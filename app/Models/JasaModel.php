<?php

namespace App\Models;

use CodeIgniter\Model;

class JasaModel extends Model
{
    protected $table = 'jasa';
    protected $primaryKey = 'id_jasa';

    protected $allowedFields = [
        'company_id',
        'nama_jasa',
        'harga'
    ];
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class CompanyModel extends Model
{
    protected $table = 'company';
    protected $primaryKey = 'id_company';

    protected $allowedFields = [
        'nama_company',
        'alamat',
        'telepon',
        'email',
        'logo',
        'invoice_template_view',
        'invoice_template_pdf'
    ];
}

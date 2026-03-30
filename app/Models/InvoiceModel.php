<?php

namespace App\Models;

use CodeIgniter\Model;

class InvoiceModel extends Model
{
    protected $table = 'invoice';
    protected $primaryKey = 'id_invoice';

    protected $allowedFields = [
        'company_id',
        'id_customer',
        'nomor_invoice',
        'tanggal',
        'due_date',
        'total',
        'status'
    ];
}

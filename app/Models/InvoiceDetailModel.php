<?php

namespace App\Models;

use CodeIgniter\Model;

class InvoiceDetailModel extends Model
{
    protected $table = 'invoice_detail';
    protected $primaryKey = 'id_detail';

    protected $allowedFields = [
        'id_invoice',
        'id_jasa',
        'qty',
        'harga',
        'subtotal'
    ];
}

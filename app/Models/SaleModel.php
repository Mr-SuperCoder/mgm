<?php

namespace App\Models;

use CodeIgniter\Model;

class SaleModel extends Model
{
    protected $table = 'sales';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'customer_id',
        'invoice_no',
        'grand_total',
        'created_at'
    ];
}
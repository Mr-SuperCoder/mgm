<?php

namespace App\Models;

use CodeIgniter\Model;

class QuotationModel extends Model
{
    protected $table = 'quotations';

    protected $primaryKey = 'id';

    protected $returnType = 'array';


    protected $allowedFields = [
        'quotation_no',
        'customer_id',
        'grand_total',
        'status',
        'notes',
        'created_at',
        'updated_at'
    ];


    protected $useTimestamps = true;

    protected $createdField = 'created_at';

    protected $updatedField = 'updated_at';
}
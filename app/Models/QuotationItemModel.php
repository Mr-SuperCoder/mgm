<?php

namespace App\Models;

use CodeIgniter\Model;

class QuotationItemModel extends Model
{

    protected $table = 'quotation_items';

    protected $primaryKey = 'id';

    protected $returnType = 'array';


    protected $allowedFields = [

        'quotation_id',
        'part_id',
        'qty',
        'price',
        'total'

    ];

}
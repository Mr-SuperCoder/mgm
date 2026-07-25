<?php

namespace App\Models;

use CodeIgniter\Model;

class PurchaseOrderItemModel extends Model
{
    protected $table = 'purchase_order_items';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'purchase_order_id',
        'item_id',
        'category_id',
        'qty',
        'cost_price'
    ];

    protected $returnType = 'array';

    protected $useTimestamps = false;
}
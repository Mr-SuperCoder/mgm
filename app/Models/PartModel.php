<?php

namespace App\Models;

use CodeIgniter\Model;

class PartModel extends Model
{
    protected $table = 'parts';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'item_id',
        'category_id',
        'supplier_id',
        'qty',
        'cost_price',
        'selling_price',
        'created_at'
    ];

    // ================= GET PARTS WITH RELATIONS =================
    public function getPartsWithRelations()
    {
        return $this->select('
                parts.*,
                items.name AS item_name,
                categories.name AS category_name,
                suppliers.name AS supplier_name
            ')
            ->join('items', 'items.id = parts.item_id', 'left')
            ->join('categories', 'categories.id = parts.category_id', 'left')
            ->join('suppliers', 'suppliers.id = parts.supplier_id', 'left')
            ->findAll();
    }

    // ================= PURCHASE REPORT =================
    public function getPurchaseReport($from = null, $to = null, $supplier = null)
    {
        $builder = $this->select('
                parts.id,
                parts.qty,
                parts.cost_price,
                parts.created_at,
                items.name AS item_name,
                categories.name AS category_name,
                suppliers.name AS supplier_name
            ')
            ->join('items', 'items.id = parts.item_id', 'left')
            ->join('categories', 'categories.id = parts.category_id', 'left')
            ->join('suppliers', 'suppliers.id = parts.supplier_id', 'left');

        if (!empty($supplier)) {
            $builder->where('parts.supplier_id', $supplier);
        }

        if (!empty($from) && !empty($to)) {
            $builder->where('DATE(parts.created_at) >=', $from)
                    ->where('DATE(parts.created_at) <=', $to);
        }

        return $builder->findAll();
    }
}
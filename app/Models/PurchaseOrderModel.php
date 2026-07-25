<?php

namespace App\Models;

use CodeIgniter\Model;

class PurchaseOrderModel extends Model
{
    protected $table = 'purchase_orders';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'po_number',
        'supplier_id',
        'order_date',
        'status'
    ];

    public function getPurchaseOrders()
    {
        return $this->select('
                purchase_orders.*,
                suppliers.name as supplier_name
            ')
            ->join(
                'suppliers',
                'suppliers.id = purchase_orders.supplier_id',
                'left'
            )
            ->orderBy('purchase_orders.id', 'DESC')
            ->findAll();
    }

    public function getPurchaseReport($from = null, $to = null, $supplier = null, $status = null)
{
    $builder = $this->db->table('purchase_orders po')
        ->select('po.*, suppliers.name as supplier_name,
                  COUNT(poi.id) as total_items')
        ->join('suppliers', 'suppliers.id = po.supplier_id', 'left')
        ->join('purchase_order_items poi', 'poi.purchase_order_id = po.id', 'left')
        ->groupBy('po.id')
        ->orderBy('po.id', 'DESC');

    if ($from && $to) {
        $builder->where('po.order_date >=', $from)
                ->where('po.order_date <=', $to);
    }

    if ($supplier) {
        $builder->where('po.supplier_id', $supplier);
    }

    if ($status) {
        $builder->where('po.status', $status);
    }

    return $builder->get()->getResultArray();
}
}
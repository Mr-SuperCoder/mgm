<?php

namespace App\Controllers;

use App\Models\PartModel;

use App\Models\SaleModel;
use App\Models\SaleItemModel;

class Dashboard extends BaseController
{
    public function index()
{
    // LOGIN CHECK
    if (!session()->get('logged_in')) {
        return redirect()->to('/login');
    }

    $partModel = new PartModel();
    $saleItemModel = new SaleItemModel();

    // Parts
    $parts = $partModel->findAll();

    $totalParts = count($parts);
    $stockItems = 0;
    $inventoryValue = 0;
    $lowStock = 0;

    foreach ($parts as $p) {

        $qty = (int) $p['qty'];
        $cost = (float) $p['cost_price'];

        $stockItems += $qty;
        $inventoryValue += $qty * $cost;

        if ($qty > 0 && $qty <= 10) {
            $lowStock++;
        }
    }

    // Recent Sales
    $recentSales = $saleItemModel
        ->select('
            sale_items.qty,
            sale_items.total,
            sales.created_at,
            customers.name AS customer_name,
            items.name AS item_name
        ')
        ->join('sales', 'sales.id = sale_items.sale_id')
        ->join('customers', 'customers.id = sales.customer_id', 'left')
        ->join('parts', 'parts.id = sale_items.part_id', 'left')
        ->join('items', 'items.id = parts.item_id', 'left')
        ->orderBy('sales.created_at', 'DESC')
        ->limit(10)
        ->findAll();

    return view('dashboard/index', [
        'totalParts'      => $totalParts,
        'stockItems'      => $stockItems,
        'inventoryValue'  => $inventoryValue,
        'lowStock'        => $lowStock,
        'parts'           => $parts,
        'recentSales'     => $recentSales
    ]);
}
}
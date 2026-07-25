<?php

namespace App\Controllers\Inventory;

use App\Controllers\BaseController;
use App\Models\PurchaseOrderModel;
use App\Models\PurchaseOrderItemModel;
use App\Models\SupplierModel;
use App\Models\ItemsModel;
use App\Models\CategoryModel;

class PurchaseOrders extends BaseController
{
    protected $purchaseOrderModel;
    protected $purchaseOrderItemModel;
    protected $supplierModel;
    protected $itemsModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->purchaseOrderModel     = new PurchaseOrderModel();
        $this->purchaseOrderItemModel = new PurchaseOrderItemModel();
        $this->supplierModel          = new SupplierModel();
        $this->itemsModel             = new ItemsModel();
        $this->categoryModel          = new CategoryModel();
    }

    // ================= INDEX =================
    public function index()
    {
        return view('inventory/purchaseOrders/index', [
            'purchaseOrders' => $this->purchaseOrderModel->getPurchaseOrders(),
            'suppliers'      => $this->supplierModel->findAll(),
            'items'          => $this->itemsModel->findAll(),
            'categories'     => $this->categoryModel->findAll()
        ]);
    }

    // ================= STORE =================
    public function store()
    {
        $supplier_id = $this->request->getPost('supplier_id');
        $order_date  = $this->request->getPost('order_date');
        $items       = $this->request->getPost('items');

        if (empty($items) || !is_array($items)) {
            return redirect()
                ->back()
                ->with('error', 'Please add at least one item.');
        }

        // Create Purchase Order
        $poNumber = 'PO-' . date('YmdHis');

        $this->purchaseOrderModel->insert([
            'po_number'   => $poNumber,
            'supplier_id' => $supplier_id,
            'order_date'  => $order_date,
            'status'      => 'Pending'
        ]);

        $purchaseOrderId = $this->purchaseOrderModel->getInsertID();

        $inserted = 0;

        foreach ($items as $row) {

            $itemId     = $row['item_id'] ?? null;
            $categoryId = $row['category_id'] ?? null;
            $qty        = $row['qty'] ?? null;
           

            if (empty($itemId) || empty($qty)) {
                continue;
            }

            $saved = $this->purchaseOrderItemModel->insert([
                'purchase_order_id' => $purchaseOrderId,
                'item_id'           => $itemId,
                'category_id'       => $categoryId,
                'qty'               => $qty,
                
            ]);

            if ($saved) {
                $inserted++;
            }
        }

        if ($inserted == 0) {

            $this->purchaseOrderModel->delete($purchaseOrderId);

            return redirect()
                ->back()
                ->with('error', 'No items were saved.');
        }

        return redirect()
            ->to(site_url('inventory/purchase-orders'))
            ->with('success', "Purchase Order created successfully with {$inserted} item(s).");
    }

    // ================= DELETE =================
    public function delete($id)
    {
        $this->purchaseOrderItemModel
            ->where('purchase_order_id', $id)
            ->delete();

        $this->purchaseOrderModel->delete($id);

        return redirect()
            ->to(site_url('inventory/purchase-orders'))
            ->with('success', 'Purchase Order deleted successfully.');
    }

    public function view($id)
{
    $po = $this->purchaseOrderModel
        ->select('purchase_orders.*, suppliers.name as supplier_name')
        ->join('suppliers', 'suppliers.id = purchase_orders.supplier_id', 'left')
        ->where('purchase_orders.id', $id)
        ->first();

    if (!$po) {
        return redirect()->back()->with('error', 'Purchase order not found');
    }

    $items = $this->purchaseOrderItemModel
        ->select('purchase_order_items.*, items.name as item_name, categories.name as category_name')
        ->join('items', 'items.id = purchase_order_items.item_id', 'left')
        ->join('categories', 'categories.id = purchase_order_items.category_id', 'left')
        ->where('purchase_order_id', $id)
        ->findAll();

    return view('inventory/purchaseOrders/view', [
        'po'    => $po,
        'items' => $items
    ]);
}

public function edit($id)
{
    $po = $this->purchaseOrderModel
        ->select('purchase_orders.*, suppliers.name as supplier_name')
        ->join('suppliers', 'suppliers.id = purchase_orders.supplier_id', 'left')
        ->where('purchase_orders.id', $id)
        ->first();

    if (!$po) {
        return redirect()->to(site_url('inventory/purchase-orders'))
            ->with('error', 'Purchase order not found');
    }

    $items = $this->purchaseOrderItemModel
        ->where('purchase_order_id', $id)
        ->findAll();

    $allItems = $this->itemsModel->findAll();

    // ✅ ADD THIS
    $categories = $this->categoryModel->findAll();

    return view('inventory/purchaseOrders/edit', [
        'po'         => $po,
        'items'      => $items,
        'allItems'   => $allItems,
        'categories' => $categories
    ]);
}

public function update($id)
{
    $db = \Config\Database::connect();
    $db->transStart();

    // UPDATE MAIN PO
    $this->purchaseOrderModel->update($id, [
        'order_date' => $this->request->getPost('order_date'),
        'status'     => $this->request->getPost('status')
    ]);

    $items = $this->request->getPost('items');

    if (is_array($items) && !empty($items)) {

        // DELETE OLD ITEMS
        $this->purchaseOrderItemModel
            ->where('purchase_order_id', $id)
            ->delete();

        foreach ($items as $row) {

            // FIX: strict validation
            if (empty($row['item_id']) || empty($row['qty'])) {
                continue;
            }

            $this->purchaseOrderItemModel->insert([
                'purchase_order_id' => $id,
                'item_id'           => $row['item_id'],
                'category_id'       => $row['category_id'] ?? null,
                'qty'               => $row['qty'],
                
            
            ]);
        }
    }

    $db->transComplete();

    if (!$db->transStatus()) {
        return redirect()
            ->back()
            ->with('error', 'Update failed. Please try again.');
    }

    return redirect()
        ->to(site_url('inventory/purchase-orders/view/'.$id))
        ->with('success', 'Purchase Order updated successfully');
}
public function download($id)
{
    while (ob_get_level()) {
        ob_end_clean();
    }

    $po = $this->purchaseOrderModel
        ->select('purchase_orders.*, suppliers.name as supplier_name')
        ->join('suppliers', 'suppliers.id = purchase_orders.supplier_id', 'left')
        ->where('purchase_orders.id', $id)
        ->first();

    if (!$po) {
        return redirect()->back()->with('error', 'PO not found');
    }

    $items = $this->purchaseOrderItemModel
        ->select('purchase_order_items.*, items.name as item_name, categories.name as category_name')
        ->join('items', 'items.id = purchase_order_items.item_id', 'left')
        ->join('categories', 'categories.id = purchase_order_items.category_id', 'left')
        ->where('purchase_order_id', $id)
        ->findAll();

    $html = view('inventory/purchaseOrders/purchaseOrder_pdf', [
        'po' => $po,
        'items' => $items
    ]);

    $options = new \Dompdf\Options();
    $options->set('isRemoteEnabled', false); // IMPORTANT FIX

    $dompdf = new \Dompdf\Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $dompdf->stream('PO-' . $po['po_number'] . '.pdf', [
        'Attachment' => true
    ]);

    return;
}

public function purchaseReport()
{
    $from     = $this->request->getGet('from');
    $to       = $this->request->getGet('to');
    $supplier = $this->request->getGet('supplier');
    $status   = $this->request->getGet('status');

    return view('inventory/reports/purchase_report', [
        'reports'   => $this->purchaseOrderModel->getPurchaseReport($from, $to, $supplier, $status),
        'suppliers' => $this->supplierModel->findAll()
    ]);
}
}
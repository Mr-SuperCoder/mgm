<?php

namespace App\Controllers\Inventory;

use App\Controllers\BaseController;
use App\Models\PartModel;
use App\Models\CategoryModel;
use App\Models\SupplierModel;
use App\Models\ItemsModel;

class Parts extends BaseController
{
    protected $partModel;
    protected $categoryModel;
    protected $supplierModel;
    protected $itemsModel;

    public function __construct()
    {
        $this->partModel     = new PartModel();
        $this->categoryModel = new CategoryModel();
        $this->supplierModel = new SupplierModel();
        $this->itemsModel    = new ItemsModel();
    }

    // ================= INDEX =================
    public function index()
    {
        return view('inventory/parts/index', [
            'parts'      => $this->partModel->getPartsWithRelations(),
            'categories' => $this->categoryModel->findAll(),
            'suppliers'  => $this->supplierModel->findAll(),
            'items'      => $this->itemsModel->findAll()
        ]);
    }

    // ================= STORE =================
    public function store()
    {
        $supplier_id = $this->request->getPost('supplier_id');
        $items = $this->request->getPost('items');

        foreach ($items as $item) {
            $this->partModel->insert([
                'item_id'       => $item['item_id'],
                'category_id'   => $item['category_id'],
                'supplier_id'   => $supplier_id,
                'qty'           => $item['qty'],
                'cost_price'    => $item['cost_price'],
                'selling_price' => $item['selling_price'],
                'created_at'    => date('Y-m-d H:i:s')
            ]);
        }

        return redirect()->to(site_url('inventory/parts'))
            ->with('success', 'Purchase saved successfully');
    }

    // ================= EDIT =================
    public function edit($id)
    {
        return view('inventory/parts/edit', [
            'part'       => $this->partModel->find($id),
            'items'      => $this->itemsModel->findAll(),
            'categories' => $this->categoryModel->findAll(),
            'suppliers'  => $this->supplierModel->findAll(),
        ]);
    }

    // ================= UPDATE =================
    public function update($id)
    {
        $this->partModel->update($id, [
            'item_id'       => $this->request->getPost('item_id'),
            'category_id'   => $this->request->getPost('category_id'),
            'supplier_id'   => $this->request->getPost('supplier_id'),
            'qty'           => $this->request->getPost('qty'),
            'cost_price'    => $this->request->getPost('cost_price'),
            'selling_price' => $this->request->getPost('selling_price'),
        ]);

        return redirect()->to(site_url('inventory/parts'))
            ->with('success', 'Part updated successfully');
    }

    // ================= DELETE =================
    public function delete($id)
    {
        $this->partModel->delete($id);

        return redirect()->to(site_url('inventory/parts'))
            ->with('success', 'Part deleted successfully');
    }

    // ======================================================
    // 🔥 CORE FILTER (USED BY VIEW / PDF / EXCEL)
    // ======================================================
    private function getReportData()
    {
        $supplier = $this->request->getGet('supplier');
        $date     = $this->request->getGet('date');
        $from     = $this->request->getGet('from');
        $to       = $this->request->getGet('to');
        $search   = $this->request->getGet('search');

        $builder = $this->partModel
            ->select('parts.*,
                      items.name AS item_name,
                      categories.name AS category_name,
                      suppliers.name AS supplier_name')
            ->join('items', 'items.id = parts.item_id', 'left')
            ->join('categories', 'categories.id = parts.category_id', 'left')
            ->join('suppliers', 'suppliers.id = parts.supplier_id', 'left');

        // supplier
        if ($supplier) {
            $builder->where('parts.supplier_id', $supplier);
        }

        // single date
        if ($date) {
            $builder->where('DATE(parts.created_at)', $date);
        }

        // range
        if ($from && $to) {
            $builder->where('parts.created_at >=', $from . ' 00:00:00')
                    ->where('parts.created_at <=', $to . ' 23:59:59');
        }

        // search
        if ($search) {

    $builder->groupStart()

        ->like('items.name', $search)

        ->orLike('categories.name', $search)

        ->orLike('suppliers.name', $search)

        ->orWhere("DATE(parts.created_at)", $search)

    ->groupEnd();

}

        return $builder->findAll();
    }

    // ================= PURCHASE REPORT =================
    public function purchaseReport()
    {
        return view('inventory/reports/purchase_report', [
            'reports'   => $this->getReportData(),
            'suppliers' => $this->supplierModel->findAll()
        ]);
    }

    // ================= STOCK REPORT =================
// ================= STOCK REPORT =================
public function stockReport()
{
    $stocks = $this->getStockData();

    $totalUnits = 0;
    $totalCostValue = 0;
    $totalSellingValue = 0;
    $totalProfit = 0;
    $lowStock = 0;
    $outStock = 0;


    foreach($stocks as $stock){

        $qty = $stock['stock_qty'];

        $cost = $stock['cost_price'];

        $selling = $stock['selling_price'];


        $totalUnits += $qty;

        $totalCostValue += ($qty * $cost);

        $totalSellingValue += ($qty * $selling);

        $totalProfit += (($selling - $cost) * $qty);


        if($qty == 0){

            $outStock++;

        }
        elseif($qty <=5){

            $lowStock++;

        }

    }


    return view('reports/stock_report', [

        'stocks'=>$stocks,

        'categories'=>$this->categoryModel->findAll(),

        'totalProducts'=>count($stocks),

        'totalUnits'=>$totalUnits,

        'totalCostValue'=>$totalCostValue,

        'totalSellingValue'=>$totalSellingValue,

        'totalProfit'=>$totalProfit,

        'lowStock'=>$lowStock,

        'outStock'=>$outStock

    ]);
}

// ======================================================
// STOCK DATA
// ======================================================
private function getStockData()
{

    $search = $this->request->getGet('search');

    $status = $this->request->getGet('status');


    $builder = $this->partModel
        ->select('
            items.name AS item_name,
            categories.name AS category_name,
            SUM(parts.qty) AS stock_qty,
            AVG(parts.cost_price) AS cost_price,
            AVG(parts.selling_price) AS selling_price
        ')
        ->join(
            'items',
            'items.id = parts.item_id',
            'left'
        )
        ->join(
            'categories',
            'categories.id = parts.category_id',
            'left'
        );


    if(!empty($search)){

        $builder->groupStart()
            ->like('items.name',$search)
            ->orLike('categories.name',$search)
        ->groupEnd();

    }


    $builder->groupBy('parts.item_id');


    $stocks = $builder->findAll();



    if($status){

        $stocks = array_filter($stocks,function($row) use ($status){

            if($status=="out"){

                return $row['stock_qty']==0;

            }


            if($status=="low"){

                return $row['stock_qty']>0 
                    && $row['stock_qty']<=5;

            }


            if($status=="healthy"){

                return $row['stock_qty']>20;

            }


            return true;

        });

    }


    return $stocks;

}
    // ================= PDF =================
    public function purchaseReportPdf()
    {
        $data['reports'] = $this->getReportData();

        $html = view('inventory/reports/purchase_pdf', $data);

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->stream("purchase_report.pdf", ["Attachment" => true]);
    }

    // ================= EXCEL =================
    public function purchaseReportExcel()
    {
        $data = $this->getReportData();

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=purchase_report.xls");

        echo "<table border='1'>
            <tr>
                <th>Item</th>
                <th>Category</th>
                <th>Supplier</th>
                <th>Qty</th>
                <th>Cost</th>
                <th>Total</th>
                <th>Date</th>
            </tr>";

        foreach ($data as $r) {
            echo "<tr>
                <td>{$r['item_name']}</td>
                <td>{$r['category_name']}</td>
                <td>{$r['supplier_name']}</td>
                <td>{$r['qty']}</td>
                <td>{$r['cost_price']}</td>
                <td>" . ($r['qty'] * $r['cost_price']) . "</td>
                <td>{$r['created_at']}</td>
            </tr>";
        }

        echo "</table>";
    }

   public function export()
{
    $data['reports'] = $this->getReportData();

    $html = view('inventory/reports/purchase_pdf', $data);

    $dompdf = new \Dompdf\Dompdf();

    $dompdf->loadHtml($html);

    $dompdf->setPaper('A4','portrait');

    $dompdf->render();

    return $dompdf->stream(
        "purchase_report.pdf",
        ["Attachment"=>true]
    );
}

// ================= STOCK PDF =================
public function stockPdf()
{
    $data['stocks'] = $this->getStockData();

    $html = view('reports/stock_pdf', $data);

    $dompdf = new \Dompdf\Dompdf();

    $dompdf->loadHtml($html);

    $dompdf->setPaper('A4', 'landscape');

    $dompdf->render();

    return $dompdf->stream(
        "stock_report.pdf",
        ["Attachment" => true]
    );
}


// ================= STOCK EXCEL =================
public function stockExcel()
{
    $data = $this->getStockData();

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=stock_report.xls");

    echo "<table border='1'>

    <tr>
        <th>Item</th>
        <th>Category</th>
        <th>Quantity</th>
        <th>Cost Price</th>
        <th>Selling Price</th>
        <th>Stock Value</th>
    </tr>";

    foreach ($data as $s) {

        echo "<tr>

        <td>{$s['item_name']}</td>

        <td>{$s['category_name']}</td>

        <td>{$s['stock_qty']}</td>

        <td>{$s['cost_price']}</td>

        <td>{$s['selling_price']}</td>

        <td>" . 
        ($s['stock_qty'] * $s['cost_price']) .
        "</td>

        </tr>";

    }

    echo "</table>";
}

private function getPartsReportData()
{

    $search = $this->request->getGet('search');


    $builder = $this->partModel
        ->select('
            parts.*,
            items.name AS item_name,
            categories.name AS category_name,
            suppliers.name AS supplier_name
        ')
        ->join(
            'items',
            'items.id = parts.item_id',
            'left'
        )
        ->join(
            'categories',
            'categories.id = parts.category_id',
            'left'
        )
        ->join(
            'suppliers',
            'suppliers.id = parts.supplier_id',
            'left'
        );


    if(!empty($search)){

        $builder->groupStart()
            ->like('items.name',$search)
            ->orLike('categories.name',$search)
            ->orLike('suppliers.name',$search)
            ->groupEnd();

    }


    return $builder->findAll();

}
}
<?php

namespace App\Controllers\Sales;

use App\Controllers\BaseController;
use App\Models\SaleModel;
use App\Models\SaleItemModel;
use App\Models\PartModel;
use App\Models\CustomerModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class Sell extends BaseController
{
    protected $saleModel;
    protected $saleItemModel;
    protected $partModel;
    protected $customerModel;

    public function __construct()
    {
        $this->saleModel     = new SaleModel();
        $this->saleItemModel = new SaleItemModel();
        $this->partModel     = new PartModel();
        $this->customerModel = new CustomerModel();
    }

    // ================= INDEX =================
    public function index()
    {
        return view('sales/sell/index', [
            'parts'     => $this->partModel->getPartsWithRelations(),
            'customers' => $this->customerModel->findAll(),
            'sales'     => $this->saleModel
                ->select('sales.*, customers.name as customer_name')
                ->join('customers', 'customers.id = sales.customer_id', 'left')
                ->orderBy('sales.id', 'DESC')
                ->findAll()
        ]);
    }

    // ================= STORE =================
    public function store()
    {
        $customerId = $this->request->getPost('customer_id');
        $items      = $this->request->getPost('items');

        if (!$customerId || empty($items)) {
            return redirect()->back()->with('error', 'Customer and items are required');
        }

        $invoice = 'INV-' . date('YmdHis');

        $saleId = $this->saleModel->insert([
            'customer_id' => $customerId,
            'invoice_no'  => $invoice,
            'grand_total' => 0,
            'created_at'  => date('Y-m-d H:i:s')
        ]);

        $grandTotal = 0;

        foreach ($items as $row) {

            $partId = $row['part_id'] ?? null;
            $qty    = (int) ($row['qty'] ?? 0);
            $price  = (float) ($row['price'] ?? 0);

            if (!$partId || $qty <= 0) continue;

            $part = $this->partModel->find($partId);
            if (!$part) continue;

            if ($part['qty'] < $qty) {
                return redirect()->back()->with('error', 'Not enough stock');
            }

            $total = $qty * $price;
            $grandTotal += $total;

            $this->saleItemModel->insert([
                'sale_id' => $saleId,
                'part_id' => $partId,
                'qty'     => $qty,
                'price'   => $price,
                'total'   => $total
            ]);

            // reduce stock
            $this->partModel
                ->set('qty', 'qty - ' . $qty, false)
                ->where('id', $partId)
                ->update();
        }

        $this->saleModel->update($saleId, [
            'grand_total' => $grandTotal
        ]);

        return redirect()->to(site_url('sales/sell'))
            ->with('success', 'Invoice created successfully');
    }

    // ================= VIEW =================
    public function view($id)
    {
        $sale = $this->saleModel
            ->select('sales.*, customers.name as customer_name')
            ->join('customers', 'customers.id = sales.customer_id', 'left')
            ->where('sales.id', $id)
            ->first();

        if (!$sale) {
            return redirect()->to(site_url('sales/sell'))
                ->with('error', 'Invoice not found');
        }

        $items = $this->saleItemModel
            ->select('
                sale_items.id,
                sale_items.sale_id,
                sale_items.part_id,
                sale_items.qty,
                sale_items.price,
                sale_items.total,
                items.name AS item_name,
                categories.name AS category_name
            ')
            ->join('parts', 'parts.id = sale_items.part_id', 'left')
            ->join('items', 'items.id = parts.item_id', 'left')
            ->join('categories', 'categories.id = parts.category_id', 'left')
            ->where('sale_items.sale_id', $id)
            ->findAll();

        return view('sales/sell/view', [
            'sale'  => $sale,
            'items' => $items
        ]);
    }

    // ================= DELETE =================
    public function delete($id)
    {
        $items = $this->saleItemModel
            ->where('sale_id', $id)
            ->findAll();

        foreach ($items as $item) {
            $this->partModel
                ->set('qty', 'qty + ' . $item['qty'], false)
                ->where('id', $item['part_id'])
                ->update();
        }

        $this->saleItemModel->where('sale_id', $id)->delete();
        $this->saleModel->delete($id);

        return redirect()->to(site_url('sales/sell'))
            ->with('success', 'Invoice deleted successfully');
    }

    // ================= DOWNLOAD PDF =================
    public function download($id)
    {
        $sale = $this->saleModel
            ->select('sales.*, customers.name as customer_name')
            ->join('customers', 'customers.id = sales.customer_id', 'left')
            ->where('sales.id', $id)
            ->first();

        if (!$sale) {
            return redirect()->to(site_url('sales/sell'))
                ->with('error', 'Invoice not found');
        }

        $items = $this->saleItemModel
            ->select('
                sale_items.qty,
                sale_items.price,
                sale_items.total,
                items.name AS item_name,
                categories.name AS category_name
            ')
            ->join('parts', 'parts.id = sale_items.part_id', 'left')
            ->join('items', 'items.id = parts.item_id', 'left')
            ->join('categories', 'categories.id = parts.category_id', 'left')
            ->where('sale_items.sale_id', $id)
            ->findAll();

        $html = view('sales/sell/invoice_pdf', [
            'sale'  => $sale,
            'items' => $items
        ]);

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $dompdf->stream("invoice_" . $id . ".pdf", ["Attachment" => true]);
    }

    public function edit($id)
{
    $sale = $this->saleModel->find($id);

    if (!$sale) {
        return redirect()->to(site_url('sales/sell'))
            ->with('error', 'Invoice not found');
    }

    $items = $this->saleItemModel
        ->where('sale_id', $id)
        ->findAll();

    return view('sales/sell/edit', [
        'sale'  => $sale,
        'items' => $items,
        'parts' => $this->partModel->getPartsWithRelations(),
        'customers' => $this->customerModel->findAll()
    ]);
}

public function update($id)
{
    $customerId = $this->request->getPost('customer_id');
    $items      = $this->request->getPost('items');

    if (!$customerId || empty($items)) {
        return redirect()->back()->with('error', 'Invalid data');
    }

    // restore stock first
    $oldItems = $this->saleItemModel->where('sale_id', $id)->findAll();

    foreach ($oldItems as $old) {
        $this->partModel
            ->set('qty', 'qty + ' . $old['qty'], false)
            ->where('id', $old['part_id'])
            ->update();
    }

    // delete old items
    $this->saleItemModel->where('sale_id', $id)->delete();

    $grandTotal = 0;

    foreach ($items as $row) {

        $partId = $row['part_id'];
        $qty    = (int)$row['qty'];
        $price  = (float)$row['price'];

        $total = $qty * $price;
        $grandTotal += $total;

        $this->saleItemModel->insert([
            'sale_id' => $id,
            'part_id' => $partId,
            'qty'     => $qty,
            'price'   => $price,
            'total'   => $total
        ]);

        $this->partModel
            ->set('qty', 'qty - ' . $qty, false)
            ->where('id', $partId)
            ->update();
    }

    $this->saleModel->update($id, [
        'customer_id' => $customerId,
        'grand_total' => $grandTotal
    ]);

    return redirect()->to(site_url('sales/sell/view/'.$id))
        ->with('success', 'Invoice updated successfully');
}


// ================= SALES REPORT =================
public function report()
{
    $sales = $this->salesReportQuery()
        ->orderBy('sales.created_at', 'DESC')
        ->findAll();

    $totalSales = 0;
    $totalCost = 0;
    $customerList = [];

    foreach ($sales as &$sale) {

        $sale['cost_total'] = $sale['cost_total'] ?? 0;
        $sale['profit'] = $sale['grand_total'] - $sale['cost_total'];

        $totalSales += $sale['grand_total'];
        $totalCost += $sale['cost_total'];

        if ($sale['customer_id']) {
            $customerList[$sale['customer_id']] = true;
        }
    }

    $totalProfit = $totalSales - $totalCost;

    return view('reports/sales_report', [

        'sales' => $sales,

        'customers' => $this->customerModel->findAll(),

        'totalSales' => $totalSales,

        'totalCost' => $totalCost,

        'totalProfit' => $totalProfit,

        'totalTransactions' => count($sales),

        'totalCustomers' => count($customerList),

        'averageSale' => count($sales)
            ? $totalSales / count($sales)
            : 0

    ]);
}
// ================= SALES REPORT PDF =================
public function reportPdf()
{
    $sales = $this->salesReportQuery()
        ->orderBy('sales.created_at', 'DESC')
        ->findAll();

    $totalSales = 0;
    $totalCost = 0;

    foreach ($sales as &$sale) {

        $sale['cost_total'] = $sale['cost_total'] ?? 0;
        $sale['profit'] = $sale['grand_total'] - $sale['cost_total'];

        $totalSales += $sale['grand_total'];
        $totalCost += $sale['cost_total'];
    }

    $html = view('reports/pdf_sales_report', [

        'sales' => $sales,

        'totalSales' => $totalSales,

        'totalCost' => $totalCost,

        'totalProfit' => $totalSales - $totalCost

    ]);

    $options = new Options();
    $options->set('isRemoteEnabled', true);

    $dompdf = new Dompdf($options);

    $dompdf->loadHtml($html);

    $dompdf->setPaper('A4', 'landscape');

    $dompdf->render();

    $dompdf->stream("Sales_Report.pdf", [
        "Attachment" => true
    ]);
}

// ================= SALES REPORT VIEW =================
public function reportView($id)
{
    $sale = $this->saleModel
        ->select('sales.*, customers.name as customer_name')
        ->join('customers', 'customers.id = sales.customer_id', 'left')
        ->where('sales.id', $id)
        ->first();


    if (!$sale) {

        return redirect()
            ->to(site_url('sales/report'))
            ->with('error','Report record not found');

    }


    $items = $this->saleItemModel
        ->select('
            sale_items.qty,
            sale_items.price,
            sale_items.total,
            items.name AS item_name,
            categories.name AS category_name
        ')
        ->join('parts','parts.id = sale_items.part_id','left')
        ->join('items','items.id = parts.item_id','left')
        ->join('categories','categories.id = parts.category_id','left')
        ->where('sale_items.sale_id',$id)
        ->findAll();


    return view('reports/report_view',[
        'sale'  => $sale,
        'items' => $items
    ]);
}

// ================= SALES REPORT EXCEL =================
public function reportExcel()
{
    $sales = $this->salesReportQuery()
        ->orderBy('sales.created_at', 'DESC')
        ->findAll();

    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=Sales_Report.csv");

    $output = fopen("php://output", "w");

    fputcsv($output, [
        'Invoice',
        'Customer',
        'Sales',
        'Cost',
        'Profit',
        'Date'
    ]);

    foreach ($sales as $sale) {

        $cost = $sale['cost_total'] ?? 0;
        $profit = $sale['grand_total'] - $cost;

        fputcsv($output, [

            $sale['invoice_no'],

            $sale['customer_name'],

            $sale['grand_total'],

            $cost,

            $profit,

            date('Y-m-d', strtotime($sale['created_at']))
        ]);
    }

    fclose($output);
    exit;
}

// =====================================================
// SALES REPORT QUERY
// Used by Report, PDF and Excel
// =====================================================
private function salesReportQuery()
{
    $period   = $this->request->getGet('period');
    $from     = $this->request->getGet('from');
    $to       = $this->request->getGet('to');
    $customer = $this->request->getGet('customer');
    $search   = $this->request->getGet('search');

    $builder = $this->saleModel
        ->select("
            sales.*,
            customers.name AS customer_name,

            (
                SELECT SUM(si.qty * p.cost_price)
                FROM sale_items si
                JOIN parts p ON p.id = si.part_id
                WHERE si.sale_id = sales.id
            ) AS cost_total
        ")
        ->join('customers', 'customers.id = sales.customer_id', 'left');

    // ================= QUICK PERIOD =================

    switch ($period) {

        case 'today':
            $builder->where('DATE(sales.created_at)', date('Y-m-d'));
            break;

        case 'week':
            $builder->where('YEARWEEK(sales.created_at,1)', date('oW'));
            break;

        case 'month':
            $builder->where('MONTH(sales.created_at)', date('m'))
                    ->where('YEAR(sales.created_at)', date('Y'));
            break;

        case 'year':
            $builder->where('YEAR(sales.created_at)', date('Y'));
            break;
    }

    // ================= DATE RANGE =================

    if (!empty($from)) {
        $builder->where('DATE(sales.created_at) >=', $from);
    }

    if (!empty($to)) {
        $builder->where('DATE(sales.created_at) <=', $to);
    }

    // ================= CUSTOMER =================

    if (!empty($customer)) {
        $builder->where('sales.customer_id', $customer);
    }

    // ================= SEARCH =================

    if (!empty($search)) {

        $builder->groupStart()
            ->like('sales.invoice_no', $search)
            ->orLike('customers.name', $search)
            ->groupEnd();

    }

    return $builder;
}
}
<?php

namespace App\Controllers\Sales;

use App\Controllers\BaseController;
use App\Models\PaymentModel;
use App\Models\SaleModel;
use App\Models\CustomerModel;

class Payments extends BaseController
{

    protected $paymentModel;
    protected $saleModel;
    protected $customerModel;


    public function __construct()
    {
        $this->paymentModel  = new PaymentModel();
        $this->saleModel     = new SaleModel();
        $this->customerModel = new CustomerModel();
    }



    // ================= PAYMENT LIST =================

    public function index()
{

    $customers = $this->customerModel
        ->select('
            customers.id,
            customers.name,

            COALESCE(
                (
                    SELECT SUM(grand_total)
                    FROM sales
                    WHERE sales.customer_id = customers.id
                ),0
            ) AS total_sales,

            COALESCE(
                (
                    SELECT SUM(payments.amount)
                    FROM payments
                    JOIN sales s2 
                    ON s2.id = payments.sale_id
                    WHERE s2.customer_id = customers.id
                ),0
            ) AS total_paid
        ')
        ->findAll();



    // TODAY PAYMENTS

    $todayPayments = $this->paymentModel

        ->where(
            'DATE(created_at)',
            date('Y-m-d')
        )

        ->selectSum('amount')

        ->first();



    // ALL PAYMENTS

    $totalPayments = $this->paymentModel

        ->selectSum('amount')

        ->first();



    // TOTAL BALANCE

    $totalBalance = 0;


    foreach($customers as $c)
    {

        $totalBalance +=
        ($c['total_sales'] ?? 0)
        -
        ($c['total_paid'] ?? 0);

    }



    return view(
        'sales/payments/index',
        [

            'customers'=>$customers,

            'sales'=>$this->saleModel
                ->orderBy('id','DESC')
                ->findAll(),


            'todayPayments'=>
                $todayPayments['amount'] ?? 0,


            'totalPayments'=>
                $totalPayments['amount'] ?? 0,


            'totalBalance'=>
                $totalBalance

        ]
    );

}


    // ================= CUSTOMER PAYMENT PAGE =================

    // ================= LOAD CUSTOMER INVOICES =================

public function customer($id)
{

    $sales = $this->saleModel

        ->select('
            sales.id,
            sales.invoice_no,
            sales.grand_total,

            (
                sales.grand_total -
                COALESCE(
                    (
                        SELECT SUM(amount)
                        FROM payments
                        WHERE payments.sale_id = sales.id
                    ),0
                )
            ) AS balance
        ')

        ->where('sales.customer_id',$id)

        ->having('balance >',0)

        ->orderBy('sales.id','DESC')

        ->findAll();



    return $this->response->setJSON($sales);

}



    // ================= MAKE PAYMENT =================

    public function store()
    {

        $this->paymentModel->insert([

            'sale_id'=>$this->request->getPost('sale_id'),

            'amount'=>$this->request->getPost('amount'),

            'payment_method'=>$this->request->getPost('payment_method'),

            'reference'=>$this->request->getPost('reference'),

            'notes'=>$this->request->getPost('notes')

        ]);


        return redirect()
    ->to(
        site_url('sales/payments/receipt/'.$this->paymentModel->getInsertID())
    )
    ->with(
        'success',
        'Payment saved successfully'
    );

    }

    /// ================= VIEW CUSTOMER PAYMENTS =================

public function view($customerId)
{

    $customer = $this->customerModel
        ->find($customerId);



    if(!$customer)
    {

        return redirect()
            ->to(site_url('sales/payments'))
            ->with(
                'error',
                'Customer not found'
            );

    }



    $payments = $this->paymentModel

        ->select('
            payments.*,
            sales.invoice_no,
            sales.grand_total
        ')

        ->join(
            'sales',
            'sales.id = payments.sale_id',
            'left'
        )

        ->where(
            'sales.customer_id',
            $customerId
        )

        ->orderBy(
            'payments.id',
            'DESC'
        )

        ->findAll();




    $totalSales = $this->saleModel

        ->selectSum(
            'grand_total'
        )

        ->where(
            'customer_id',
            $customerId
        )

        ->first();



    $totalPaid = $this->paymentModel

        ->selectSum(
            'amount'
        )

        ->join(
            'sales',
            'sales.id = payments.sale_id'
        )

        ->where(
            'sales.customer_id',
            $customerId
        )

        ->first();




    return view(
        'sales/payments/view',
        [

            'customer'=>$customer,

            'payments'=>$payments,

            'totalSales'=>$totalSales['grand_total'] ?? 0,

            'totalPaid'=>$totalPaid['amount'] ?? 0

        ]
    );

}

// ================= DOWNLOAD PAYMENT PDF =================

public function download($customerId)
{

    $customer = $this->customerModel
        ->find($customerId);



    if(!$customer)
    {

        return redirect()
            ->to(site_url('sales/payments'))
            ->with(
                'error',
                'Customer not found'
            );

    }



    $payments = $this->paymentModel

        ->select('
            payments.*,
            sales.invoice_no
        ')

        ->join(
            'sales',
            'sales.id = payments.sale_id',
            'left'
        )

        ->where(
            'sales.customer_id',
            $customerId
        )

        ->orderBy(
            'payments.id',
            'DESC'
        )

        ->findAll();




    $totalSales = $this->saleModel

        ->selectSum('grand_total')

        ->where(
            'customer_id',
            $customerId
        )

        ->first();



    $totalPaid = $this->paymentModel

        ->selectSum('amount')

        ->join(
            'sales',
            'sales.id = payments.sale_id'
        )

        ->where(
            'sales.customer_id',
            $customerId
        )

        ->first();



    $html = view(
        'sales/payments/payment_pdf',
        [

            'customer'=>$customer,

            'payments'=>$payments,

            'totalSales'=>$totalSales['grand_total'] ?? 0,

            'totalPaid'=>$totalPaid['amount'] ?? 0

        ]
    );



    $options = new \Dompdf\Options();


    $options->set(
        'isRemoteEnabled',
        true
    );



    $dompdf = new \Dompdf\Dompdf($options);



    $dompdf->loadHtml($html);



    $dompdf->setPaper(
        'A4',
        'portrait'
    );



    $dompdf->render();



    return $dompdf->stream(
        'payment_statement_'.$customer['name'].'.pdf',
        [
            'Attachment'=>true
        ]
    );


}

// ================= PAYMENT RECEIPT =================

public function receipt($id)
{

    $payment = $this->paymentModel

        ->select('
            payments.*,
            sales.invoice_no,
            sales.customer_id,
            customers.name AS customer_name
        ')

        ->join(
            'sales',
            'sales.id = payments.sale_id'
        )

        ->join(
            'customers',
            'customers.id = sales.customer_id'
        )

        ->where(
            'payments.id',
            $id
        )

        ->first();



    if(!$payment)
    {

        return redirect()
            ->to(site_url('sales/payments'));

    }



    return view(
        'sales/payments/receipt',
        [
            'payment'=>$payment
        ]
    );

}

// ================= DOWNLOAD RECEIPT PDF =================

public function receiptDownload($id)
{


    $payment = $this->paymentModel

        ->select('
            payments.*,
            sales.invoice_no,
            customers.name AS customer_name
        ')

        ->join(
            'sales',
            'sales.id = payments.sale_id'
        )

        ->join(
            'customers',
            'customers.id = sales.customer_id'
        )

        ->where(
            'payments.id',
            $id
        )

        ->first();



    $html = view(
        'sales/payments/receipt_pdf',
        [
            'payment'=>$payment
        ]
    );



    $options = new \Dompdf\Options();

    $options->set(
        'isRemoteEnabled',
        true
    );



    $dompdf = new \Dompdf\Dompdf($options);


    $dompdf->loadHtml($html);


    $dompdf->setPaper(
        'A5',
        'portrait'
    );


    $dompdf->render();



    return $dompdf->stream(
        'receipt_'.$payment['id'].'.pdf',
        [
            'Attachment'=>true
        ]
    );


}

}
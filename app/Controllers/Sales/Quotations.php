<?php

namespace App\Controllers\Sales;

use App\Controllers\BaseController;

use App\Models\QuotationModel;
use App\Models\QuotationItemModel;
use App\Models\PartModel;
use App\Models\CustomerModel;


class Quotations extends BaseController
{

    protected $quotationModel;
    protected $quotationItemModel;
    protected $partModel;
    protected $customerModel;



    public function __construct()
    {

        $this->quotationModel =
            new QuotationModel();


        $this->quotationItemModel =
            new QuotationItemModel();


        $this->partModel =
            new PartModel();


        $this->customerModel =
            new CustomerModel();

    }



    // ================= LIST =================

    // ================= LIST =================

// ================= LIST =================

public function index()
{

    $search = $this->request->getGet('search');


    $builder = $this->quotationModel

        ->select(
            'quotations.*, customers.name AS customer_name'
        )

        ->join(
            'customers',
            'customers.id = quotations.customer_id',
            'left'
        );


    if(!empty($search)){

        $builder->groupStart()

            ->like(
                'quotations.quotation_no',
                $search
            )

            ->orLike(
                'customers.name',
                $search
            )

            ->orLike(
                'quotations.status',
                $search
            )

            ->orLike(
                'quotations.grand_total',
                $search
            )

        ->groupEnd();

    }



    $quotations = $builder

        ->orderBy(
            'quotations.id',
            'DESC'
        )

        ->findAll();



    return view(
        'sales/quotations/index',
        [

            'quotations'=>$quotations,


            'customers'=>
                $this->customerModel
                ->orderBy('name','ASC')
                ->findAll(),


            'parts'=>
                $this->partModel
                ->getPartsWithRelations(),


            'search'=>$search

        ]
    );

}




    // ================= CREATE =================

    public function create()
    {

        return view(
            'sales/quotations/create',
            [

                'customers'=>
                    $this->customerModel->findAll(),

                'parts'=>
                    $this->partModel->getPartsWithRelations()

            ]
        );

    }





    // ================= STORE =================

    public function store()
    {


        $customer =
            $this->request->getPost('customer_id');


        $items =
            $this->request->getPost('items');



        if(!$customer || empty($items))
        {

            return redirect()->back()
                ->with('error','Customer and items required');

        }



        $quotationNo =
            'QT-'.date('YmdHis');



        $id =
        $this->quotationModel->insert([

    'quotation_no'=>$quotationNo,

    'customer_id'=>$customer,

    'grand_total'=>0,

    'status'=>'Draft'

]);



        $totalAmount = 0;



        foreach($items as $row)
        {

            $qty =
                (int)$row['qty'];


            $price =
                (float)$row['price'];


            $line =
                $qty*$price;



            $totalAmount += $line;



            $this->quotationItemModel->insert([

                'quotation_id'=>$id,

                'part_id'=>$row['part_id'],

                'qty'=>$qty,

                'price'=>$price,

                'total'=>$line

            ]);

        }



        $this->quotationModel->update(
            $id,
            [
                'grand_total'=>$totalAmount
            ]
        );



        return redirect()
            ->to(site_url('sales/quotations'))
            ->with(
                'success',
                'Quotation created successfully'
            );

    }





    // ================= VIEW =================

    public function view($id)
{

    $quotation =
    $this->quotationModel

    ->select(
        'quotations.*, customers.name AS customer_name'
    )

    ->join(
        'customers',
        'customers.id = quotations.customer_id',
        'left'
    )

    ->where(
        'quotations.id',
        $id
    )

    ->first();



    $items =
    $this->quotationItemModel

    ->select(
        '
        quotation_items.*,
        items.name AS item_name,
        categories.name AS category_name
        '
    )

    ->join(
        'parts',
        'parts.id = quotation_items.part_id',
        'left'
    )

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

    ->where(
        'quotation_items.quotation_id',
        $id
    )

    ->findAll();



    return view(
        'sales/quotations/view',
        [
            'quotation'=>$quotation,
            'items'=>$items
        ]
    );

}


// ================= EDIT =================
// ================= EDIT =================

public function edit($id)
{

    $quotation = $this->quotationModel

        ->select(
            'quotations.*, customers.name AS customer_name'
        )

        ->join(
            'customers',
            'customers.id = quotations.customer_id',
            'left'
        )

        ->where(
            'quotations.id',
            $id
        )

        ->first();



    if(!$quotation)
    {
        return redirect()
            ->to(site_url('sales/quotations'))
            ->with(
                'error',
                'Quotation not found'
            );
    }



    $items = $this->quotationItemModel

        ->select(
            'quotation_items.*, 
             items.name AS item_name'
        )

        ->join(
            'parts',
            'parts.id = quotation_items.part_id'
        )

        ->join(
            'items',
            'items.id = parts.item_id'
        )

        ->where(
            'quotation_items.quotation_id',
            $id
        )

        ->findAll();



    return view(
        'sales/quotations/edit',
        [

            'quotation'=>$quotation,

            'items'=>$items,

            'customers'=>$this->customerModel
                ->orderBy('name','ASC')
                ->findAll(),

            'parts'=>$this->partModel
                ->getPartsWithRelations()

        ]
    );

}





// ================= UPDATE =================

public function update($id)
{


    $customer =
        $this->request->getPost('customer_id');


    $items =
        $this->request->getPost('items');



    if(!$customer || empty($items))
    {

        return redirect()
            ->back()
            ->with(
                'error',
                'Customer and items required'
            );

    }




    // remove old quotation items

    $this->quotationItemModel

        ->where(
            'quotation_id',
            $id
        )

        ->delete();




    $total = 0;



    foreach($items as $row)
    {


        $qty =
            (int)$row['qty'];


        $price =
            (float)$row['price'];


        $line =
            $qty * $price;



        $total += $line;



        $this->quotationItemModel->insert([

            'quotation_id'=>$id,

            'part_id'=>$row['part_id'],

            'qty'=>$qty,

            'price'=>$price,

            'total'=>$line

        ]);


    }




    // update quotation header

    $this->quotationModel->update(

        $id,

        [

            'customer_id'=>$customer,

            'grand_total'=>$total,

            'status'=>'Draft'

        ]

    );




    return redirect()

        ->to(
            site_url('sales/quotations/view/'.$id)
        )

        ->with(

            'success',

            'Quotation updated successfully'

        );


}


    // ================= DELETE =================

    public function delete($id)
    {

        $this->quotationItemModel
            ->where('quotation_id',$id)
            ->delete();


        $this->quotationModel
            ->delete($id);



        return redirect()
            ->to(site_url('sales/quotations'))
            ->with(
                'success',
                'Quotation deleted'
            );

    }

   

// ================= DOWNLOAD PDF =================

public function download($id)
{

    // Get quotation + customer information
    $quotation = $this->quotationModel
        ->select('
            quotations.*,
            customers.name AS customer_name,
            customers.phone,
            customers.email,
            customers.address
        ')
        ->join(
            'customers',
            'customers.id = quotations.customer_id',
            'left'
        )
        ->where(
            'quotations.id',
            $id
        )
        ->first();


    if (!$quotation) {

        return redirect()
            ->to(site_url('sales/quotations'))
            ->with(
                'error',
                'Quotation not found'
            );
    }



    // Get quotation items
    $items = $this->quotationItemModel

        ->select('
            quotation_items.qty,
            quotation_items.price,
            quotation_items.total,

            items.name AS item_name,

            categories.name AS category_name

        ')

        ->join(
            'parts',
            'parts.id = quotation_items.part_id',
            'left'
        )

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

        ->where(
            'quotation_items.quotation_id',
            $id
        )

        ->findAll();



    // Debug if items are missing
    if(empty($items)){

        return redirect()
            ->to(site_url('sales/quotations/view/'.$id))
            ->with(
                'error',
                'Quotation has no items'
            );

    }



    $data = [

        'quotation' => $quotation,

        'items' => $items

    ];



    $html = view(
        'sales/quotations/quotation_pdf',
        $data
    );



    $options = new \Dompdf\Options();

    $options->set(
        'isRemoteEnabled',
        true
    );


    $options->set(
        'defaultFont',
        'DejaVu Sans'
    );



    $dompdf = new \Dompdf\Dompdf($options);



    $dompdf->loadHtml($html);



    $dompdf->setPaper(
        'A4',
        'portrait'
    );



    $dompdf->render();



    return $dompdf->stream(
        'Quotation_'.$quotation['quotation_no'].'.pdf',
        [
            'Attachment'=>true
        ]
    );

}

}
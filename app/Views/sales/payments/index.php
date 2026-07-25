<?= $this->include('layout/header'); ?>

<style>

/* ===============================
   PAYMENT MODAL ABOVE EVERYTHING
   =============================== */

#paymentModal {
    z-index: 999999 !important;
}


#paymentModal + .modal-backdrop,
.modal-backdrop {
    z-index: 999998 !important;
}



/* Center modal vertically */

#paymentModal .modal-dialog {

    min-height: calc(100vh - 1rem);

    display:flex;

    align-items:center;

}



/* Make modal wider */

#paymentModal .modal-dialog {

    max-width: 900px;

}



/* Prevent sidebar/header overlap */

.modal {

    position: fixed !important;

    top:0;

    left:0;

    width:100%;

    height:100%;

    overflow:hidden;

}



/* Select dropdown if you use select2 later */

.select2-container {

    z-index:1000000 !important;

}


</style>

<div class="row g-3 mb-4">


<div class="col-md-3">

<div class="card shadow-sm border-0 bg-success text-white">

<div class="card-body">


<div class="d-flex justify-content-between">


<div>

<small>
Today's Payments
</small>


<h3 class="fw-bold mt-2">

Tsh <?= number_format($todayPayments,2) ?>

</h3>


</div>


<i class="fas fa-calendar-day fa-2x"></i>


</div>


</div>

</div>

</div>





<div class="col-md-3">

<div class="card shadow-sm border-0 bg-primary text-white">

<div class="card-body">


<div class="d-flex justify-content-between">


<div>

<small>
Total Received
</small>


<h3 class="fw-bold mt-2">

Tsh <?= number_format($totalPayments,2) ?>

</h3>


</div>


<i class="fas fa-money-bill-wave fa-2x"></i>


</div>


</div>

</div>

</div>






<div class="col-md-3">

<div class="card shadow-sm border-0 bg-danger text-white">

<div class="card-body">


<div class="d-flex justify-content-between">


<div>

<small>
Outstanding Balance
</small>


<h3 class="fw-bold mt-2">

Tsh <?= number_format($totalBalance,2) ?>

</h3>


</div>


<i class="fas fa-exclamation-triangle fa-2x"></i>


</div>


</div>

</div>

</div>







<div class="col-md-3">

<div class="card shadow-sm border-0 bg-warning">

<div class="card-body">


<div class="d-flex justify-content-between">


<div>

<small>
Customers
</small>


<h3 class="fw-bold mt-2">

<?= count($customers) ?>

</h3>


</div>


<i class="fas fa-users fa-2x"></i>


</div>


</div>

</div>

</div>


</div>
<div class="container-fluid mt-4">


    <!-- ALERTS -->
    <?php if(session()->getFlashdata('success')): ?>

        <div class="alert alert-success alert-dismissible fade show">
            <?= session()->getFlashdata('success') ?>

            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>

    <?php endif; ?>


    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">

                <i class="fas fa-money-bill-wave text-success"></i>

                Customer Payments

            </h3>

            <small class="text-muted">
                Manage customer invoice payments
            </small>

        </div>


    </div>



    <!-- SEARCH -->

    <div class="card shadow-sm mb-3">

        <div class="card-body">


            <input type="text"
                   id="searchCustomer"
                   class="form-control"
                   placeholder="Search customer...">


        </div>

    </div>




    <!-- TABLE -->

    <div class="card shadow-sm border-0">


        <div class="card-body">


            <div class="table-responsive">


            <table class="table table-hover align-middle" id="customerTable">


                <thead class="table-dark">


                <tr>

                    <th>#</th>

                    <th>Customer</th>

                    <th>Total Sales</th>

                    <th>Paid</th>

                    <th>Balance</th>

                    <th>Status</th>

                    <th>Action</th>


                </tr>


                </thead>



                <tbody>


                <?php $i=1; ?>


                <?php foreach($customers as $customer): ?>


                <?php

                $balance =
                ($customer['total_sales'] ?? 0)
                -
                ($customer['total_paid'] ?? 0);

                ?>


                <tr class="customer-row">


                    <td><?= $i++ ?></td>


                    <td class="customer-name">

                        <?= esc($customer['name']) ?>

                    </td>



                    <td>

                        Tsh <?= number_format($customer['total_sales'],2) ?>

                    </td>



                    <td class="text-success">

                        Tsh <?= number_format($customer['total_paid'],2) ?>

                    </td>



                    <td class="text-danger fw-bold">

                        Tsh <?= number_format($balance,2) ?>

                    </td>



                    <td>


                        <?php if($balance <= 0): ?>


                            <span class="badge bg-success">
                                Paid
                            </span>


                        <?php else: ?>


                            <span class="badge bg-warning text-dark">
                                Pending
                            </span>


                        <?php endif; ?>


                    </td>



                    <td>
<a href="<?= site_url('sales/payments/view/'.$customer['id']) ?>"
class="btn btn-info btn-sm text-white">

<i class="fas fa-eye"></i>

View

</a>

                        <button 
                        class="btn btn-primary btn-sm paymentBtn"

                        data-id="<?= $customer['id'] ?>"

                        data-name="<?= esc($customer['name']) ?>"

                        >

                            <i class="fas fa-plus"></i>

                            Payment

                        </button>


                    </td>



                </tr>



                <?php endforeach; ?>


                </tbody>


            </table>


            </div>


        </div>


    </div>



</div>





<!-- PAYMENT MODAL -->

<div class="modal fade" id="paymentModal">


<div class="modal-dialog modal-lg modal-dialog-centered">


<div class="modal-content">


<form method="post"
action="<?= site_url('sales/payments/store') ?>">



<div class="modal-header">


<h5 class="modal-title">

Make Payment

</h5>


<button class="btn-close"
data-bs-dismiss="modal"></button>


</div>



<div class="modal-body">


<input type="hidden"
name="customer_id"
id="customer_id">



<div class="mb-3">

<label class="form-label">
Customer
</label>

<input type="text"
id="customer_name"
class="form-control"
readonly>

</div>




<div class="mb-3">


<label class="form-label">

Select Invoice

</label>


<select name="sale_id"
id="invoiceList"
class="form-select"
required>


<option value="">

Select Invoice

</option>


</select>


</div>





<div class="row">


<div class="col-md-6">


<label>
Amount
</label>


<input type="number"
name="amount"
class="form-control"
required>


</div>



<div class="col-md-6">


<label>
Payment Method
</label>


<select name="payment_method"
class="form-select">


<option>Cash</option>

<option>Bank</option>

<option>Mobile Money</option>


</select>


</div>


</div>





<div class="mt-3">


<label>
Reference
</label>


<input type="text"
name="reference"
class="form-control">


</div>




<div class="mt-3">


<label>
Notes
</label>


<textarea name="notes"
class="form-control"></textarea>


</div>



</div>



<div class="modal-footer">


<button class="btn btn-success w-100">

Save Payment

</button>


</div>



</form>


</div>


</div>


</div>







<script>


// ================= SEARCH CUSTOMER =================

document.getElementById('searchCustomer')
.addEventListener('keyup', function(){


    let value = this.value.toLowerCase();


    document.querySelectorAll('.customer-row')
    .forEach(row => {


        let name =
        row.querySelector('.customer-name')
        .innerText
        .toLowerCase();



        row.style.display =
        name.includes(value) ? '' : 'none';


    });


});





// ================= OPEN PAYMENT MODAL + LOAD INVOICES =================


document.querySelectorAll('.paymentBtn')
.forEach(btn => {


    btn.addEventListener('click', function(){



        let id =
        this.dataset.id;


        let name =
        this.dataset.name;




        // Set customer details

        document.getElementById('customer_id').value = id;

        document.getElementById('customer_name').value = name;




        // Invoice dropdown

        let select =
        document.getElementById('invoiceList');



        select.innerHTML =
        '<option value="">Loading invoices...</option>';





        fetch("<?= site_url('sales/payments/customer/') ?>" + id)


        .then(response => {


            if(!response.ok){

                throw new Error('Failed to load invoices');

            }


            return response.json();


        })


        .then(data => {



            select.innerHTML =
            '<option value="">Select Invoice</option>';




            if(data.length === 0){


                select.innerHTML =
                '<option value="">No unpaid invoices found</option>';


                return;

            }





            data.forEach(invoice => {



                let option =
                document.createElement('option');



                option.value =
                invoice.id;



                option.textContent =
                invoice.invoice_no +
                ' - Tsh ' +
                Number(invoice.grand_total)
                .toLocaleString();



                option.dataset.amount =
                invoice.grand_total;



                select.appendChild(option);



            });



        })


        .catch(error => {


            console.error(error);



            select.innerHTML =
            '<option value="">Error loading invoices</option>';



        });







        // Show modal

        let modalElement =
        document.getElementById('paymentModal');



        let modal =
        bootstrap.Modal.getOrCreateInstance(modalElement);



        modal.show();




    });


});





// ================= AUTO FILL PAYMENT AMOUNT =================


document.getElementById('invoiceList')
.addEventListener('change', function(){



    let amountInput =
    document.querySelector('[name="amount"]');



    let selected =
    this.options[this.selectedIndex];



    if(selected.dataset.amount){


        amountInput.value =
        selected.dataset.amount;


    }
    else{


        amountInput.value = '';

    }



});



</script>


<?= $this->include('layout/footer'); ?>
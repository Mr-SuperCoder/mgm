
<?= $this->include('layout/header'); ?>


<!-- SELECT2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />


<style>

/* Put modal above sidebar/header */
.modal {
    z-index: 99999 !important;
}

.modal-backdrop {
    z-index: 99998 !important;
}


/* Center modal */
.modal-dialog {
    min-height: calc(100vh - 1rem);
}


/* Select2 inside bootstrap modal */
.select2-container {
    width: 100% !important;
}

.select2-container--default 
.select2-selection--single {

    height: 38px;
    padding: 5px;

}


</style>




<div class="container-fluid mt-4">



<?php if(session()->getFlashdata('success')): ?>

<div class="alert alert-success">
<?= session()->getFlashdata('success') ?>
</div>

<?php endif; ?>



<?php if(session()->getFlashdata('error')): ?>

<div class="alert alert-danger">
<?= session()->getFlashdata('error') ?>
</div>

<?php endif; ?>





<div class="d-flex justify-content-between align-items-center mb-4">


<div>

<h3 class="fw-bold">
Quotations
</h3>


<p class="text-muted">
Manage customer quotations
</p>

</div>



<button class="btn btn-primary"
data-bs-toggle="modal"
data-bs-target="#quotationModal">

<i class="fas fa-plus"></i>

New Quotation

</button>


</div>






<div class="card shadow-sm">

<div class="card-body">


<form method="get"
action="<?= site_url('sales/quotations') ?>"
class="row mb-3">


<div class="col-md-10">

<input type="text"
name="search"
class="form-control"
placeholder="Search quotation number, customer, status or total..."
value="<?= esc($search ?? '') ?>">


</div>



<div class="col-md-2">


<button class="btn btn-primary w-100">

<i class="fas fa-search"></i>

Search

</button>


</div>


</form>


<div class="table-responsive">


<table class="table table-bordered table-hover align-middle">


<thead class="table-dark">


<tr>

<th>#</th>

<th>Quotation No</th>

<th>Customer</th>

<th>Total</th>

<th>Status</th>

<th>Date</th>

<th width="150">
Actions
</th>

</tr>


</thead>




<tbody>


<?php if(!empty($quotations)): ?>


<?php $i=1; ?>


<?php foreach($quotations as $q): ?>


<tr>


<td>
<?= $i++ ?>
</td>


<td>
<?= esc($q['quotation_no']) ?>
</td>


<td>
<?= esc($q['customer_name']) ?>
</td>


<td>
<?= number_format($q['grand_total'],2) ?>
</td>



<td>

<span class="badge bg-secondary">

<?= esc($q['status']) ?>

</span>

</td>



<td>

<?= date(
'd-m-Y',
strtotime($q['created_at'])
) ?>

</td>



<td class="text-center">


<a href="<?= site_url('sales/quotations/view/'.$q['id']) ?>"
class="btn btn-sm btn-info text-white">

<i class="fas fa-eye"></i>

</a>



<a href="<?= site_url('sales/quotations/edit/'.$q['id']) ?>"
class="btn btn-sm btn-primary">

<i class="fas fa-edit"></i>

</a>



<a href="<?= site_url('sales/quotations/delete/'.$q['id']) ?>"
class="btn btn-sm btn-danger"
onclick="return confirm('Delete quotation?')">

<i class="fas fa-trash"></i>

</a>


</td>


</tr>


<?php endforeach; ?>



<?php else: ?>


<tr>

<td colspan="7"
class="text-center text-muted">

No quotations found

</td>

</tr>


<?php endif; ?>


</tbody>


</table>


</div>


</div>


</div>


</div>









<!-- ================= CREATE QUOTATION MODAL ================= -->


<div class="modal fade"
id="quotationModal"
tabindex="-1">


<div class="modal-dialog modal-xl modal-dialog-centered">


<form method="POST"
action="<?= site_url('sales/quotations/store') ?>"
class="modal-content">



<div class="modal-header">


<h5 class="modal-title fw-bold">

Create Quotation

</h5>


<button type="button"
class="btn-close"
data-bs-dismiss="modal">

</button>


</div>





<div class="modal-body">



<label class="fw-bold">

Customer

</label>


<select name="customer_id"
class="form-select customer-select mb-3"
required>


<option value="">
Search Customer
</option>


<?php foreach($customers as $c): ?>

<option value="<?= $c['id'] ?>">

<?= esc($c['name']) ?>

</option>


<?php endforeach; ?>


</select>






<hr>


<h6 class="fw-bold">

Quotation Items

</h6>






<table class="table table-bordered"
id="itemsTable">



<thead class="table-light">


<tr>


<th>
Part
</th>


<th width="120">
Qty
</th>


<th width="150">
Price
</th>


<th width="150">
Total
</th>


<th width="50">

</th>


</tr>


</thead>



<tbody>


<tr>



<td>


<select name="items[0][part_id]"
class="form-select part-select"
required>


<option value="">
Search Part
</option>



<?php foreach($parts as $p): ?>


<option value="<?= $p['id'] ?>">


<?= esc($p['item_name']) ?>


</option>


<?php endforeach; ?>


</select>


</td>





<td>


<input type="number"
name="items[0][qty]"
class="form-control qty"
value="1"
min="1">


</td>





<td>


<input type="number"
name="items[0][price]"
class="form-control price"
step="0.01"
required>


</td>





<td>


<input type="number"
name="items[0][total]"
class="form-control total"
readonly>


</td>





<td>


<button type="button"
class="btn btn-danger btn-sm remove">


<i class="fas fa-trash"></i>


</button>


</td>


</tr>


</tbody>



</table>





<button type="button"
class="btn btn-success btn-sm"
id="addRow">


<i class="fas fa-plus"></i>

Add Item


</button>




</div>






<div class="modal-footer">


<button class="btn btn-primary w-100">


<i class="fas fa-save"></i>

Save Quotation


</button>


</div>




</form>


</div>


</div>







<!-- JQUERY + SELECT2 -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>






<script>


// Initialize Select2
function initSelect2(){

    $('.part-select').select2({

        dropdownParent: $('#quotationModal'),

        width: '100%',

        placeholder: 'Search Part',

        allowClear: true

    });


    $('.customer-select').select2({

        dropdownParent: $('#quotationModal'),

        width: '100%',

        placeholder: 'Search Customer',

        allowClear: true

    });

}





$(document).ready(function(){

    initSelect2();

});





let row = 1;



$('#addRow').click(function(){


    let html = `

<tr>


<td>


<select name="items[${row}][part_id]"
class="form-select part-select"
required>


<option value="">
Search Part
</option>


<?php foreach($parts as $p): ?>

<option value="<?= $p['id'] ?>">

<?= esc($p['item_name']) ?>

</option>

<?php endforeach; ?>


</select>


</td>



<td>

<input type="number"
name="items[${row}][qty]"
class="form-control qty"
value="1"
min="1">

</td>




<td>

<input type="number"
name="items[${row}][price]"
class="form-control price"
step="0.01">

</td>




<td>

<input type="number"
name="items[${row}][total]"
class="form-control total"
readonly>

</td>



<td>

<button type="button"
class="btn btn-danger btn-sm remove">

<i class="fas fa-trash"></i>

</button>

</td>


</tr>


`;



    $('#itemsTable tbody').append(html);



    // Initialize only the new part dropdown

    $('#itemsTable tbody tr:last .part-select').select2({

        dropdownParent: $('#quotationModal'),

        width:'100%',

        placeholder:'Search Part',

        allowClear:true

    });



    row++;


});







$(document).on('click','.remove',function(){


    $(this).closest('tr').remove();


});






$(document).on('keyup','.qty,.price',function(){


    let tr = $(this).closest('tr');


    let qty =
    parseFloat(tr.find('.qty').val()) || 0;


    let price =
    parseFloat(tr.find('.price').val()) || 0;


    tr.find('.total').val(
        qty * price
    );


});



</script>




<?= $this->include('layout/footer'); ?>


<?= $this->include('layout/header'); ?>


<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">


<style>

.select2-container{
    width:100%!important;
}

.select2-selection--single{
    height:38px!important;
    padding:5px;
}

</style>



<div class="container-fluid mt-4">


<div class="d-flex justify-content-between align-items-center mb-4">


<div>

<h3 class="fw-bold">
Edit Quotation
</h3>

<p class="text-muted">
Update quotation information
</p>

</div>



<a href="<?= site_url('sales/quotations') ?>"
class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>
Back

</a>


</div>




<div class="card shadow-sm">


<div class="card-body">



<form method="POST"
action="<?= site_url('sales/quotations/update/'.$quotation['id']) ?>">



<!-- CUSTOMER -->

<div class="mb-4">


<label class="fw-bold">

Customer

</label>


<select name="customer_id"
class="form-select customer-select"
required>


<?php foreach($customers as $c): ?>


<option value="<?= $c['id'] ?>"
<?= $c['id']==$quotation['customer_id']?'selected':'' ?>>

<?= esc($c['name']) ?>

</option>


<?php endforeach; ?>


</select>


</div>




<h5 class="fw-bold">
Quotation Items
</h5>



<table class="table table-bordered"
id="itemsTable">


<thead class="table-dark">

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


<?php $row=0; ?>


<?php foreach($items as $item): ?>


<tr>


<td>


<select name="items[<?= $row ?>][part_id]"
class="form-select part-select"
required>


<?php foreach($parts as $p): ?>


<option value="<?= $p['id'] ?>"
<?= $p['id']==$item['part_id']?'selected':'' ?>>

<?= esc($p['item_name']) ?>

</option>


<?php endforeach; ?>


</select>


</td>



<td>

<input type="number"
name="items[<?= $row ?>][qty]"
class="form-control qty"
value="<?= $item['qty'] ?>"
min="1">

</td>



<td>

<input type="number"
name="items[<?= $row ?>][price]"
class="form-control price"
value="<?= $item['price'] ?>"
step="0.01">

</td>



<td>

<input type="number"
name="items[<?= $row ?>][total]"
class="form-control total"
value="<?= $item['total'] ?>"
readonly>

</td>



<td>

<button type="button"
class="btn btn-danger btn-sm remove">

<i class="fas fa-trash"></i>

</button>

</td>


</tr>


<?php $row++; ?>


<?php endforeach; ?>



</tbody>


</table>




<button type="button"
class="btn btn-success btn-sm"
id="addRow">

<i class="fas fa-plus"></i>

Add Item

</button>



<hr>


<button class="btn btn-primary w-100">

<i class="fas fa-save"></i>

Update Quotation

</button>




</form>


</div>

</div>


</div>





<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>




<script>


function initSelect2(){


$('.part-select').select2({

width:'100%',

placeholder:'Search Part'

});


$('.customer-select').select2({

width:'100%',

placeholder:'Search Customer'

});


}



$(document).ready(function(){

initSelect2();

});




let row = <?= $row ?>;




$('#addRow').click(function(){


let html = `


<tr>


<td>

<select name="items[${row}][part_id]"
class="form-select part-select"
required>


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
value="1"
class="form-control qty">

</td>



<td>

<input type="number"
name="items[${row}][price]"
step="0.01"
class="form-control price">

</td>



<td>

<input type="number"
readonly
name="items[${row}][total]"
class="form-control total">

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



$('#itemsTable tbody tr:last .part-select').select2({

width:'100%'

});


row++;


});





$(document).on('click','.remove',function(){


$(this).closest('tr').remove();


});





$(document).on('keyup','.qty,.price',function(){


let tr=$(this).closest('tr');


let qty=parseFloat(
tr.find('.qty').val()
)||0;


let price=parseFloat(
tr.find('.price').val()
)||0;



tr.find('.total')
.val(qty*price);


});


</script>



<?= $this->include('layout/footer'); ?>
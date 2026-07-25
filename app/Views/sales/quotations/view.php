<?= $this->include('layout/header'); ?>


<div class="container-fluid mt-4">


<!-- HEADER -->

<div class="d-flex justify-content-between align-items-center mb-4">


<div>

<h3 class="fw-bold">
Quotation Details
</h3>

<p class="text-muted">
View quotation information
</p>

</div>



<div>

<a href="<?= site_url('sales/quotations') ?>"
class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>
Back

</a>


<a href="<?= site_url('sales/quotations/download/'.$quotation['id']) ?>"
class="btn btn-danger">

<i class="fas fa-file-pdf"></i>
Download PDF

</a>


</div>


</div>





<!-- QUOTATION INFO -->


<div class="card shadow-sm mb-4">


<div class="card-body">


<div class="row">


<div class="col-md-3">

<strong>
Quotation No
</strong>

<p>
<?= esc($quotation['quotation_no']) ?>
</p>

</div>



<div class="col-md-3">

<strong>
Customer
</strong>

<p>
<?= esc($quotation['customer_name']) ?>
</p>

</div>




<div class="col-md-3">

<strong>
Date
</strong>

<p>

<?= date(
'd M Y',
strtotime($quotation['created_at'])
) ?>

</p>

</div>




<div class="col-md-3">

<strong>
Status
</strong>

<p>

<span class="badge bg-secondary">

<?= esc($quotation['status']) ?>

</span>

</p>

</div>



</div>




</div>


</div>






<!-- ITEMS -->


<div class="card shadow-sm">


<div class="card-body">


<h5 class="fw-bold mb-3">

Quotation Items

</h5>



<div class="table-responsive">


<table class="table table-bordered table-hover">


<thead class="table-dark">


<tr>


<th width="50">
#
</th>


<th>
Item
</th>


<th>
Category
</th>


<th>
Quantity
</th>


<th>
Price
</th>


<th>
Total
</th>


</tr>


</thead>



<tbody>



<?php if(!empty($items)): ?>


<?php $i=1; ?>


<?php foreach($items as $item): ?>


<tr>


<td>

<?= $i++ ?>

</td>


<td>

<?= esc($item['item_name']) ?>

</td>


<td>

<?= esc($item['category_name'] ?? '-') ?>

</td>


<td>

<?= number_format($item['qty']) ?>

</td>


<td>

<?= number_format($item['price'],2) ?>

</td>


<td>

<?= number_format($item['total'],2) ?>

</td>


</tr>


<?php endforeach; ?>




<tr>


<td colspan="5"
class="text-end fw-bold">

Grand Total

</td>


<td class="fw-bold text-success">


<?= number_format(
$quotation['grand_total'],
2
) ?>


</td>


</tr>




<?php else: ?>


<tr>

<td colspan="6"
class="text-center text-muted">

No quotation items found

</td>

</tr>


<?php endif; ?>



</tbody>


</table>


</div>



</div>


</div>



</div>



<?= $this->include('layout/footer'); ?>
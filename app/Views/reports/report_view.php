<?= $this->include('layout/header'); ?>


<div class="container-fluid mt-4">


<div class="card shadow-sm border-0 rounded-4">

<div class="card-body">


<div class="d-flex justify-content-between mb-4">


<div>

<h3 class="fw-bold">

<i class="fas fa-file-invoice text-primary"></i>

Sales Report Details

</h3>


<small class="text-muted">

Invoice Information

</small>

</div>



<div>


<a href="<?= site_url('sales/report') ?>"
class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Back

</a>


<a href="<?= site_url('sales/sell/download/'.$sale['id']) ?>"
class="btn btn-danger">

<i class="fas fa-file-pdf"></i>

PDF

</a>


</div>


</div>



<!-- INVOICE INFO -->

<div class="row mb-4">


<div class="col-md-4">

<label class="text-muted">
Invoice Number
</label>

<h5>
<?= esc($sale['invoice_no']) ?>
</h5>

</div>



<div class="col-md-4">

<label class="text-muted">
Customer
</label>

<h5>
<?= esc($sale['customer_name'] ?? 'Walk In Customer') ?>
</h5>

</div>



<div class="col-md-4">

<label class="text-muted">
Date
</label>

<h5>
<?= date('d M Y',strtotime($sale['created_at'])) ?>
</h5>

</div>


</div>



<!-- ITEMS TABLE -->

<div class="table-responsive">


<table class="table table-bordered">


<thead class="table-dark">

<tr>

<th>#</th>

<th>Item</th>

<th>Category</th>

<th>Qty</th>

<th>Price</th>

<th>Total</th>


</tr>

</thead>


<tbody>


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
<?= esc($item['category_name']) ?>
</td>


<td>
<?= $item['qty'] ?>
</td>


<td>

Tsh <?= number_format($item['price'],2) ?>

</td>


<td>

Tsh <?= number_format($item['total'],2) ?>

</td>


</tr>


<?php endforeach; ?>


</tbody>


</table>


</div>



<div class="text-end mt-4">


<h3 class="text-success fw-bold">

Grand Total:

Tsh <?= number_format($sale['grand_total'],2) ?>

</h3>


</div>



</div>

</div>

</div>


<?= $this->include('layout/footer'); ?>
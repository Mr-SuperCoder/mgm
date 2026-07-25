<?= $this->include('layout/header'); ?>


<div class="container-fluid mt-4">


<div class="d-flex justify-content-between align-items-center mb-4">


<div>

<h3 class="fw-bold">

Customer Payment History

</h3>


<p class="text-muted">

Payment records and balances

</p>


</div>


<a href="<?= site_url('sales/payments') ?>"
class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Back

</a>


<a href="<?= site_url('sales/payments/download/'.$customer['id']) ?>"
class="btn btn-danger">

<i class="fas fa-file-pdf"></i>

Download PDF

</a>


</div>




<div class="row mb-4">


<div class="col-md-4">

<div class="card shadow-sm">

<div class="card-body">

<h6>
Customer
</h6>

<h5 class="fw-bold">

<?= esc($customer['name']) ?>

</h5>


</div>

</div>

</div>



<div class="col-md-4">

<div class="card shadow-sm">

<div class="card-body">

<h6>
Total Sales
</h6>


<h4 class="text-primary">

Tsh <?= number_format($totalSales,2) ?>

</h4>


</div>

</div>

</div>



<div class="col-md-4">

<div class="card shadow-sm">

<div class="card-body">

<h6>
Total Paid
</h6>


<h4 class="text-success">

Tsh <?= number_format($totalPaid,2) ?>

</h4>


</div>

</div>

</div>


</div>







<div class="card shadow-sm">


<div class="card-body">


<h5 class="fw-bold mb-3">

Payments

</h5>



<div class="table-responsive">


<table class="table table-bordered table-hover">


<thead class="table-dark">


<tr>

<th>#</th>

<th>Invoice</th>

<th>Amount</th>

<th>Method</th>

<th>Reference</th>

<th>Date</th>


</tr>


</thead>


<tbody>


<?php if(!empty($payments)): ?>


<?php $i=1; ?>


<?php foreach($payments as $p): ?>


<tr>


<td>
<?= $i++ ?>
</td>


<td>

<?= esc($p['invoice_no']) ?>

</td>


<td>

Tsh <?= number_format($p['amount'],2) ?>

</td>


<td>

<?= esc($p['payment_method']) ?>

</td>


<td>

<?= esc($p['reference']) ?>

</td>


<td>

<?= date(
'd-m-Y',
strtotime($p['created_at'])
) ?>

</td>


</tr>


<?php endforeach; ?>


<?php else: ?>


<tr>

<td colspan="6"
class="text-center text-muted">

No payments found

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
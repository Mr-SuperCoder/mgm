<?= $this->include('layout/header'); ?>

<?= $this->section('content') ?>


<div class="container-fluid">


<!-- PAGE TITLE -->

<div class="d-flex justify-content-between align-items-center mb-4">

<h3>

<i class="fas fa-boxes-stacked text-primary"></i>

Stock Report

</h3>


<div>

<a href="<?= site_url('inventory/reports/stock/pdf?' . http_build_query($_GET)) ?>" 
class="btn btn-danger">

<i class="fas fa-file-pdf"></i>
PDF

</a>


<a href="<?= site_url('inventory/reports/stock/excel?' . http_build_query($_GET)) ?>" 
class="btn btn-success">

<i class="fas fa-file-excel"></i>
Excel

</a>


<button onclick="window.print()" 
class="btn btn-secondary">

<i class="fas fa-print"></i>
Print

</button>

</div>


</div>



<!-- SUMMARY CARDS -->

<div class="row g-3 mb-4">


<div class="col-lg-3 col-md-6">

<div class="card border-0 shadow-sm rounded-4 bg-primary text-white">

<div class="card-body">

<div class="d-flex justify-content-between">

<div>

<small>Total Products</small>

<h3 class="fw-bold mt-2">

<?= $totalProducts ?>

</h3>

</div>

<i class="fas fa-boxes fa-2x opacity-75"></i>

</div>

</div>

</div>

</div>




<div class="col-lg-3 col-md-6">

<div class="card border-0 shadow-sm rounded-4 bg-success text-white">

<div class="card-body">

<div class="d-flex justify-content-between">

<div>

<small>Total Units</small>

<h3 class="fw-bold mt-2">

<?= number_format($totalUnits) ?>

</h3>

</div>


<i class="fas fa-layer-group fa-2x opacity-75"></i>


</div>

</div>

</div>

</div>




<div class="col-lg-3 col-md-6">

<div class="card border-0 shadow-sm rounded-4 bg-warning text-dark">

<div class="card-body">

<div class="d-flex justify-content-between">


<div>

<small>Inventory Cost</small>


<h4 class="fw-bold mt-2">

Tsh <?= number_format($totalCostValue,2) ?>

</h4>


</div>


<i class="fas fa-money-bill fa-2x opacity-75"></i>


</div>

</div>

</div>

</div>





<div class="col-lg-3 col-md-6">

<div class="card border-0 shadow-sm rounded-4 bg-danger text-white">


<div class="card-body">


<div class="d-flex justify-content-between">


<div>


<small>Expected Profit</small>


<h4 class="fw-bold mt-2">

Tsh <?= number_format($totalProfit,2) ?>

</h4>


</div>


<i class="fas fa-chart-line fa-2x opacity-75"></i>


</div>


</div>


</div>


</div>


</div>

<!-- STOCK FILTERS -->

<div class="card shadow-sm border-0 mb-4">

<div class="card-body">


<form method="get" class="row g-3">


<div class="col-md-4">

<label class="form-label">
Search Item
</label>


<input type="text"
name="search"
value="<?= request()->getGet('search') ?>"
class="form-control"
placeholder="Item or category">


</div>



<div class="col-md-4">


<label class="form-label">
Stock Status
</label>


<select name="status"
class="form-select">


<option value="">
All Stock
</option>


<option value="out"
<?= request()->getGet('status')=='out'?'selected':'' ?>>
Out Of Stock
</option>



<option value="low"
<?= request()->getGet('status')=='low'?'selected':'' ?>>
Low Stock
</option>



<option value="healthy"
<?= request()->getGet('status')=='healthy'?'selected':'' ?>>
Healthy Stock
</option>


</select>


</div>




<div class="col-md-4 d-grid">

<label class="form-label">
&nbsp;
</label>


<button class="btn btn-primary">

<i class="fas fa-filter"></i>

Filter

</button>


</div>


</form>


</div>

</div>


<!-- STOCK TABLE -->


<div class="card shadow">


<div class="card-header bg-primary text-white">


<i class="fas fa-table"></i>

Available Stock Details


</div>



<div class="card-body">


<table class="table table-striped table-hover">


<thead class="table-dark">


<tr>

<th>#</th>

<th>Item</th>

<th>Category</th>

<th>Quantity</th>

<th>Cost Price</th>

<th>Selling Price</th>

<th>Stock Value</th>

<th>Profit</th>

<th>Status</th>


</tr>


</thead>



<tbody>


<?php $i=1; ?>


<?php foreach($stocks as $stock): ?>


<tr>


<td><?= $i++ ?></td>


<td>
<?= esc($stock['item_name']) ?>
</td>


<td>
<?= esc($stock['category_name']) ?>
</td>


<td>

<span class="badge bg-primary">

<?= $stock['stock_qty'] ?>

</span>

</td>



<td>

<?= number_format($stock['cost_price'],2) ?>

</td>


<td>

<?= number_format($stock['selling_price'],2) ?>

</td>



<td>


<?= number_format(

$stock['stock_qty'] * $stock['cost_price']

,2) ?>


</td>



<td class="text-success">


<?= number_format(

($stock['selling_price']-$stock['cost_price'])
*
$stock['stock_qty']

,2)

?>


</td>




<td>


<?php if($stock['stock_qty'] <=5): ?>


<span class="badge bg-danger">

Low Stock

</span>


<?php elseif($stock['stock_qty'] <=20): ?>


<span class="badge bg-warning">



</span>


<?php else: ?>


<span class="badge bg-success">

Available

</span>


<?php endif; ?>


</td>


</tr>


<?php endforeach; ?>


</tbody>


</table>


</div>

</div>


</div>



<?= $this->include('layout/footer'); ?>
<?= $this->include('layout/header'); ?>

<?php
// ================= SUMMARY CALCULATION =================
$totalQty = 0;
$totalCost = 0;
$totalValue = 0;

foreach ($reports as $r) {
    $qty = $r['qty'] ?? 0;
    $cost = $r['cost_price'] ?? 0;

    $totalQty += $qty;
    $totalCost += $cost;
    $totalValue += $qty * $cost;
}
?>

<div class="container-fluid mt-4">

<!-- ================= HEADER ================= -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold">Parts Purchase Report</h3>
        <p class="text-muted">Search purchases by supplier, date, item, category</p>
    </div>

    <div>
        <a href="<?= site_url('inventory/reports/purchase/pdf?'.http_build_query($_GET)) ?>"
           class="btn btn-danger">
            📄 PDF
        </a>

        <a href="<?= site_url('inventory/reports/purchase/excel?'.http_build_query($_GET)) ?>"
           class="btn btn-success">
            📊 Excel
        </a>
    </div>

</div>

<!-- ================= SUMMARY CARDS ================= -->
<div class="row mb-4">

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <small class="text-muted">Total Quantity</small>
                <h4 class="fw-bold"><?= $totalQty ?></h4>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <small class="text-muted">Total Cost</small>
                <h4 class="fw-bold">Tsh <?= number_format($totalCost,2) ?></h4>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <small class="text-muted">Total Value</small>
                <h4 class="fw-bold">Tsh <?= number_format($totalValue,2) ?></h4>
            </div>
        </div>
    </div>

</div>

<!-- ================= FILTER CARD ================= -->
<div class="card shadow-sm mb-4">

<div class="card-header fw-bold">
🔎 Purchase Search Filter
</div>

<div class="card-body">

<form method="GET">

<div class="row g-3">

<!-- SUPPLIER -->
<div class="col-md-3">
<label class="form-label">Supplier</label>
<select name="supplier" class="form-control">
<option value="">All Suppliers</option>
<?php foreach($suppliers as $s): ?>
<option value="<?= $s['id'] ?>"
<?= ($_GET['supplier'] ?? '')==$s['id']?'selected':'' ?>>
<?= esc($s['name']) ?>
</option>
<?php endforeach; ?>
</select>
</div>

<!-- SINGLE DATE -->
<div class="col-md-3">
<label class="form-label">Single Date</label>
<input type="date" name="date"
value="<?= $_GET['date'] ?? '' ?>"
class="form-control">
</div>

<!-- FROM -->
<div class="col-md-3">
<label class="form-label">From Date</label>
<input type="date" name="from"
value="<?= $_GET['from'] ?? '' ?>"
class="form-control">
</div>

<!-- TO -->
<div class="col-md-3">
<label class="form-label">To Date</label>
<input type="date" name="to"
value="<?= $_GET['to'] ?? '' ?>"
class="form-control">
</div>

<!-- SEARCH -->
<div class="col-md-8">
<label class="form-label">Search Item / Category / Supplier</label>
<input type="text" name="search"
value="<?= $_GET['search'] ?? '' ?>"
class="form-control"
placeholder="Example: brake pad, engine oil, Toyota">
</div>

<!-- BUTTONS -->
<div class="col-md-4 d-flex align-items-end">

<button class="btn btn-primary me-2 w-50">
🔍 Search
</button>

<a href="<?= current_url() ?>"
class="btn btn-secondary w-50">
Clear
</a>

</div>

</div>

</form>

</div>

</div>

<!-- ================= TABLE ================= -->
<div class="card shadow-sm">

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle">

<thead class="table-dark">
<tr>
<th>Item</th>
<th>Category</th>
<th>Supplier</th>
<th>Qty</th>
<th>Cost</th>
<th>Total</th>
<th>Date</th>
</tr>
</thead>

<tbody>

<?php if(!empty($reports)): ?>
<?php foreach($reports as $r): ?>

<tr>

<td><?= esc($r['item_name']) ?></td>
<td><?= esc($r['category_name']) ?></td>
<td><?= esc($r['supplier_name']) ?></td>
<td><?= $r['qty'] ?></td>
<td>Tsh <?= number_format($r['cost_price'],2) ?></td>
<td>Tsh <?= number_format($r['qty']*$r['cost_price'],2) ?></td>
<td><?= date('d-m-Y', strtotime($r['created_at'])) ?></td>

</tr>

<?php endforeach; ?>
<?php else: ?>

<tr>
<td colspan="7" class="text-center text-muted">
No records found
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
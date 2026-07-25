<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>

body{
    font-family: DejaVu Sans;
    font-size:12px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th,
table td{
    border:1px solid #000;
    padding:8px;
}

th{
    background:#f2f2f2;
}

h2{
    text-align:center;
}

</style>
</head>
<body>

<h2>Sales Report</h2>

<table>

<thead>

<tr>
<th>#</th>
<th>Invoice</th>
<th>Customer</th>
<th>Total</th>
<th>Date</th>
</tr>

</thead>

<tbody>

<?php $i=1; ?>

<?php foreach($sales as $sale): ?>

<tr>

<td><?= $i++ ?></td>

<td><?= esc($sale['invoice_no']) ?></td>

<td><?= esc($sale['customer_name'] ?? 'Walk In Customer') ?></td>

<td>Tsh <?= number_format($sale['grand_total'],2) ?></td>

<td><?= date('d-m-Y',strtotime($sale['created_at'])) ?></td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

<h3 style="margin-top:20px">
Total Sales:
Tsh <?= number_format($totalSales,2) ?>
</h3>

</body>
</html>
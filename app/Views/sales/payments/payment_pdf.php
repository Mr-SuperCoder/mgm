<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<style>

body{

font-family: DejaVu Sans, sans-serif;

font-size:11px;

color:#333;

}


.header{

text-align:center;

border-bottom:2px solid #2563eb;

padding-bottom:10px;

margin-bottom:15px;

}


.title{

font-size:18px;

font-weight:bold;

color:#1e40af;

}



.info{

background:#f8fafc;

padding:10px;

border:1px solid #ddd;

margin-bottom:15px;

}


table{

width:100%;

border-collapse:collapse;

}



th{

background:#1e40af;

color:white;

padding:6px;

border:1px solid #ddd;

}



td{

padding:5px;

border:1px solid #ddd;

}



.total{

margin-top:15px;

font-weight:bold;

}



.footer{

margin-top:20px;

text-align:center;

font-size:10px;

color:#777;

}


</style>

</head>


<body>



<div class="header">

<div class="title">

MGM SPARE PARTS MANAGEMENT SYSTEM

</div>


<div>

Customer Payment Statement

</div>


</div>





<div class="info">


<strong>
Customer:
</strong>

<?= esc($customer['name']) ?>

<br>


<strong>
Phone:
</strong>

<?= esc($customer['phone'] ?? '') ?>


<br>


<strong>
Email:
</strong>

<?= esc($customer['email'] ?? '') ?>


</div>





<table>


<tr>

<th>
#
</th>

<th>
Invoice
</th>

<th>
Amount Paid
</th>

<th>
Method
</th>

<th>
Reference
</th>

<th>
Date
</th>


</tr>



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

<?= date('d-m-Y',strtotime($p['created_at'])) ?>

</td>


</tr>


<?php endforeach; ?>


</table>




<div class="total">


Total Sales:
Tsh <?= number_format($totalSales,2) ?>

<br>


Total Paid:
Tsh <?= number_format($totalPaid,2) ?>


<br>


Balance:

Tsh <?= number_format($totalSales-$totalPaid,2) ?>


</div>





<div class="footer">

Generated on <?= date('d M Y H:i') ?>


<br>

MGM Spare Parts Management System

</div>



</body>

</html>
<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<style>

body{
    font-family: DejaVu Sans, sans-serif;
    font-size:11px;
    color:#333;
    margin:20px;
}


.header{

    text-align:center;
    border-bottom:2px solid #2563eb;
    padding-bottom:10px;
    margin-bottom:15px;

}


.logo{

    width:80px;

}


.title{

    font-size:18px;
    font-weight:bold;
    color:#1e40af;

}


.subtitle{

    color:#6b7280;
    font-size:11px;

}



.info-box{

    background:#f8fafc;
    border:1px solid #dbeafe;
    padding:10px;
    margin-bottom:15px;

}



table{

    width:100%;
    border-collapse:collapse;

}



.info-table td{

    padding:4px;

}



.label{

    font-weight:bold;
    color:#1e40af;

}



th{

    background:#1e40af;
    color:white;
    padding:6px;
    border:1px solid #ccc;

}



td{

    padding:5px;
    border:1px solid #ddd;

}



tbody tr:nth-child(even){

    background:#f8fafc;

}



.total{

    margin-top:15px;
    text-align:right;
    font-size:14px;
    font-weight:bold;

}



.footer{

    margin-top:25px;
    border-top:1px solid #ddd;
    text-align:center;
    padding-top:8px;
    color:#666;

}


</style>

</head>


<body>


<?php

$logoPath = FCPATH.'images/logo.jpeg';

$logoBase64='';


if(file_exists($logoPath)){

    $logoBase64 =
    base64_encode(
        file_get_contents($logoPath)
    );

}

?>



<div class="header">


<?php if($logoBase64): ?>

<img class="logo"
src="data:image/jpeg;base64,<?= $logoBase64 ?>">


<?php endif; ?>


<div class="title">

MGM SPARE PARTS

</div>


<div class="subtitle">

Customer Quotation

</div>


</div>





<div class="info-box">


<table class="info-table">


<tr>

<td class="label">
Quotation No
</td>

<td>
<?= esc($quotation['quotation_no']) ?>
</td>



<td class="label">
Date
</td>

<td>
<?= !empty($quotation['created_at']) 
? date('d M Y',strtotime($quotation['created_at'])) 
: date('d M Y') ?>
</td>


</tr>




<tr>

<td class="label">
Customer
</td>

<td colspan="3">

<?= esc($quotation['customer_name']) ?>

</td>


</tr>



<tr>

<td class="label">
Phone
</td>

<td>

<?= esc($quotation['phone']) ?>

</td>


<td class="label">
Email
</td>

<td>

<?= esc($quotation['email']) ?>

</td>


</tr>



<tr>

<td class="label">
Address
</td>

<td colspan="3">

<?= esc($quotation['address']) ?>

</td>


</tr>



</table>


</div>






<table>


<thead>

<tr>

<th width="40">
S/N
</th>


<th>
Item
</th>


<th>
Category
</th>


<th>
Qty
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


<?php $sn=1; ?>


<?php foreach($items as $item): ?>


<tr>


<td>
<?= $sn++ ?>
</td>


<td>
<?= esc($item['item_name']) ?>
</td>


<td>
<?= esc($item['category_name']) ?>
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



</tbody>


</table>





<div class="total">

Grand Total:
<?= number_format(
$quotation['grand_total'],
2
) ?>


</div>




<div class="footer">

MGM Spare Parts Management System
<br>

Quotation generated on
<?= date('d M Y H:i') ?>



</div>



</body>

</html>
<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<style>

body{
    font-family: Arial, sans-serif;
    font-size: 12px;
}


h2{
    text-align:center;
    margin-bottom:20px;
}


table{

    width:100%;
    border-collapse:collapse;

}


table th{

    background:#343a40;
    color:white;
    padding:8px;

}


table td{

    border:1px solid #ddd;
    padding:7px;

}


.text-right{

    text-align:right;

}


.summary{

    margin-bottom:20px;

}


.summary table td{

    border:none;

}


.success{

    color:green;

}


.warning{

    color:#d39e00;

}


.danger{

    color:red;

}


</style>


</head>


<body>


<h2>
Inventory Stock Report
</h2>



<div class="summary">


<table>


<tr>

<td>
Generated Date:
</td>

<td>
<?= date('d M Y H:i') ?>
</td>


</tr>


</table>


</div>





<table>


<thead>

<tr>

<th>#</th>

<th>Item</th>

<th>Category</th>

<th>Qty</th>

<th>Cost Price</th>

<th>Selling Price</th>

<th>Stock Cost</th>

<th>Potential Profit</th>

<th>Status</th>


</tr>


</thead>



<tbody>


<?php $i=1; ?>


<?php foreach($stocks as $stock): ?>


<tr>


<td>
<?= $i++ ?>
</td>


<td>
<?= esc($stock['item_name']) ?>
</td>


<td>
<?= esc($stock['category_name']) ?>
</td>


<td class="text-right">

<?= number_format($stock['stock_qty']) ?>

</td>



<td class="text-right">

<?= number_format($stock['cost_price'],2) ?>

</td>




<td class="text-right">

<?= number_format($stock['selling_price'],2) ?>

</td>




<td class="text-right">

<?= number_format(
    $stock['stock_qty'] *
    $stock['cost_price']
,2) ?>

</td>




<td class="text-right success">

<?= number_format(

(
$stock['selling_price']
-
$stock['cost_price']
)
*
$stock['stock_qty']

,2)

?>

</td>




<td>


<?php if($stock['stock_qty'] == 0): ?>


<span class="danger">

Out Of Stock

</span>


<?php elseif($stock['stock_qty'] <=5): ?>


<span class="danger">

Low Stock

</span>


<?php elseif($stock['stock_qty'] <=20): ?>


<span class="warning">

Medium

</span>


<?php else: ?>


<span class="success">

Available

</span>


<?php endif; ?>


</td>



</tr>


<?php endforeach; ?>


</tbody>



</table>



<br><br>


<table>


<tr>


<td>

<strong>Total Products:</strong>

<?= count($stocks) ?>


</td>


<td>

<strong>Total Units:</strong>

<?= number_format(array_sum(array_column($stocks,'stock_qty'))) ?>


</td>


</tr>


</table>



</body>

</html>
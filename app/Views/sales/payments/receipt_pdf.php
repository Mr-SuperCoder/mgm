<!DOCTYPE html>
<html>

<head>

<style>

body{

font-family: DejaVu Sans;

font-size:12px;

text-align:center;

}


.header{

border-bottom:2px solid #2563eb;

padding-bottom:10px;

}


.title{

font-size:18px;

font-weight:bold;

color:#1e40af;

}


.box{

margin-top:20px;

border:1px solid #ddd;

padding:15px;

}


.amount{

font-size:22px;

font-weight:bold;

color:#16a34a;

}


.footer{

margin-top:30px;

font-size:10px;

color:#777;

}


</style>

</head>


<body>


<div class="header">

<div class="title">

MGM SPARE PARTS

</div>


Payment Receipt


</div>



<div class="box">


<p>

Receipt No:

<?= $payment['id'] ?>

</p>


<p>

Customer:

<?= esc($payment['customer_name']) ?>

</p>


<p>

Invoice:

<?= esc($payment['invoice_no']) ?>

</p>



<div class="amount">

Tsh <?= number_format($payment['amount'],2) ?>

</div>



<p>

Payment Method:

<?= esc($payment['payment_method']) ?>

</p>


<p>

Reference:

<?= esc($payment['reference']) ?>

</p>


<p>

Date:

<?= date('d M Y H:i',
strtotime($payment['created_at'])) ?>

</p>



</div>




<div class="footer">

Thank you for your payment

<br>

MGM Spare Parts Management System

</div>


</body>

</html>
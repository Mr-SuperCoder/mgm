<?= $this->include('layout/header'); ?>


<div class="container mt-5">


<div class="card shadow">

<div class="card-body text-center">


<h3 class="fw-bold text-success">

<i class="fas fa-check-circle"></i>

Payment Received

</h3>


<hr>


<h5>
Receipt No:
<?= $payment['id'] ?>
</h5>


<h5>

Customer:

<?= esc($payment['customer_name']) ?>

</h5>



<h2 class="text-primary">

Tsh <?= number_format($payment['amount'],2) ?>

</h2>



<p>

Invoice:

<?= esc($payment['invoice_no']) ?>

</p>



<p>

Method:

<?= esc($payment['payment_method']) ?>

</p>



<p>

Reference:

<?= esc($payment['reference']) ?>

</p>



<p>

Date:

<?= date(
'd M Y H:i',
strtotime($payment['created_at'])
) ?>

</p>




<a href="<?= site_url('sales/payments/receipt/download/'.$payment['id']) ?>"
class="btn btn-danger">

<i class="fas fa-file-pdf"></i>

Download Receipt

</a>



<a href="<?= site_url('sales/payments') ?>"
class="btn btn-secondary">

Back

</a>


</div>

</div>


</div>


<?= $this->include('layout/footer'); ?>
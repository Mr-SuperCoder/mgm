
<?= $this->include('layout/header'); ?>

<div class="container-fluid mt-4">

    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
       
        <div>
            <h3 class="fw-bold mb-1">
                <i class="fas fa-chart-line text-primary"></i>
                Sales Report
            </h3>

            <p class="text-muted mb-0">
                View, search, filter and export all sales transactions.
            </p>
        </div>

        <div>

            <a href="<?= site_url('sales/report/excel?' . http_build_query($_GET)) ?>"
               class="btn btn-success">

                <i class="fas fa-file-excel"></i>
                Excel

            </a>

            <a href="<?= site_url('sales/report/pdf?' . http_build_query($_GET)) ?>"
               class="btn btn-danger">

                <i class="fas fa-file-pdf"></i>
                PDF

            </a>

            <button onclick="window.print()"
                    class="btn btn-dark">

                <i class="fas fa-print"></i>
                Print

            </button>

        </div>

    </div>



    <!-- SUMMARY CARDS -->

<div class="row g-3 mb-4">


<!-- TOTAL SALES -->

<div class="col-xl-3 col-md-6">

<div class="card border-0 shadow-sm rounded-4 bg-primary text-white">

<div class="card-body">

<div class="d-flex justify-content-between">

<div>

<small>Total Sales</small>

<h3 class="fw-bold mt-2">
Tsh <?= number_format($totalSales ?? 0,2) ?>
</h3>

</div>

<i class="fas fa-wallet fa-2x opacity-75"></i>

</div>

</div>

</div>

</div>



<!-- TOTAL COST -->

<div class="col-xl-3 col-md-6">

<div class="card border-0 shadow-sm rounded-4 bg-danger text-white">

<div class="card-body">

<div class="d-flex justify-content-between">

<div>

<small>Total Cost</small>

<h3 class="fw-bold mt-2">

Tsh <?= number_format($totalCost ?? 0,2) ?>

</h3>

</div>

<i class="fas fa-box fa-2x opacity-75"></i>


</div>

</div>

</div>

</div>




<!-- PROFIT -->

<div class="col-xl-3 col-md-6">

<div class="card border-0 shadow-sm rounded-4 bg-success text-white">

<div class="card-body">

<div class="d-flex justify-content-between">

<div>

<small>Total Profit</small>

<h3 class="fw-bold mt-2">

Tsh <?= number_format($totalProfit ?? 0,2) ?>

</h3>

</div>


<i class="fas fa-chart-line fa-2x opacity-75"></i>


</div>

</div>

</div>

</div>





<!-- TRANSACTIONS -->

<div class="col-xl-3 col-md-6">

<div class="card border-0 shadow-sm rounded-4 bg-dark text-white">

<div class="card-body">

<div class="d-flex justify-content-between">

<div>

<small>Transactions</small>

<h3 class="fw-bold mt-2">

<?= $totalTransactions ?? 0 ?>

</h3>

</div>


<i class="fas fa-shopping-cart fa-2x opacity-75"></i>


</div>

</div>

</div>

</div>





<!-- CUSTOMERS -->

<div class="col-xl-3 col-md-6">

<div class="card border-0 shadow-sm rounded-4 bg-warning text-dark">

<div class="card-body">

<div class="d-flex justify-content-between">

<div>

<small>Customers</small>

<h3 class="fw-bold mt-2">

<?= $totalCustomers ?? 0 ?>

</h3>

</div>


<i class="fas fa-users fa-2x opacity-75"></i>


</div>

</div>

</div>

</div>





<!-- AVERAGE SALE -->

<div class="col-xl-3 col-md-6">

<div class="card border-0 shadow-sm rounded-4 bg-info text-white">

<div class="card-body">

<div class="d-flex justify-content-between">

<div>

<small>Average Sale</small>


<h3 class="fw-bold mt-2">

Tsh <?= number_format($averageSale ?? 0,2) ?>

</h3>


</div>


<i class="fas fa-chart-bar fa-2x opacity-75"></i>


</div>

</div>

</div>

</div>



</div>

<!-- QUICK FILTERS -->

<div class="card shadow-sm border-0 mb-4">

    <div class="card-body">

        <div class="d-flex flex-wrap gap-2">

            <a href="<?= site_url('sales/report') ?>"
               class="btn <?= request()->getGet('period') ? 'btn-outline-dark' : 'btn-dark' ?>">

                <i class="fas fa-globe"></i>

                All

            </a>

            <a href="<?= site_url('sales/report?period=today') ?>"
               class="btn <?= request()->getGet('period')=='today' ? 'btn-primary' : 'btn-outline-primary' ?>">

                Today

            </a>

            <a href="<?= site_url('sales/report?period=week') ?>"
               class="btn <?= request()->getGet('period')=='week' ? 'btn-primary' : 'btn-outline-primary' ?>">

                This Week

            </a>

            <a href="<?= site_url('sales/report?period=month') ?>"
               class="btn <?= request()->getGet('period')=='month' ? 'btn-primary' : 'btn-outline-primary' ?>">

                This Month

            </a>

            <a href="<?= site_url('sales/report?period=year') ?>"
               class="btn <?= request()->getGet('period')=='year' ? 'btn-primary' : 'btn-outline-primary' ?>">

                This Year

            </a>

        </div>

    </div>

</div>


    <div class="card shadow-sm border-0 rounded-4">

        <div class="card-body">

            <!-- FILTERS -->
            <form method="GET" class="row g-3 mb-4">

                <div class="col-md-2">

                    <label class="form-label">From Date</label>

                    <input
                        type="date"
                        name="from"
                        value="<?= request()->getGet('from') ?>"
                        class="form-control">

                </div>



                <div class="col-md-2">

                    <label class="form-label">To Date</label>

                    <input
                        type="date"
                        name="to"
                        value="<?= request()->getGet('to') ?>"
                        class="form-control">

                </div>



                <div class="col-md-3">

                    <label class="form-label">Customer</label>

                    <select
                        name="customer"
                        class="form-select">

                        <option value="">All Customers</option>

                        <?php foreach($customers as $customer): ?>

                            <option
                                value="<?= $customer['id']; ?>"
                                <?= request()->getGet('customer') == $customer['id'] ? 'selected' : '' ?>>

                                <?= esc($customer['name']); ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>



                <div class="col-md-3">

                    <label class="form-label">Search</label>

                    <input
                        type="text"
                        name="search"
                        value="<?= request()->getGet('search') ?>"
                        class="form-control"
                        placeholder="Invoice or Customer">

                </div>



                <div class="col-md-2 d-grid">

                    <label class="form-label">&nbsp;</label>

                    <button class="btn btn-primary">

                        <i class="fas fa-filter"></i>

                        Filter

                    </button>

                </div>

            </form>



            <!-- TABLE -->
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">

<tr>

<th>#</th>

<th>Invoice</th>

<th>Customer</th>

<th>Sales</th>

<th>Cost</th>

<th>Profit</th>

<th>Date</th>

<th class="text-center">Action</th>

</tr>

</thead>

                    <tbody>

                    <?php if(!empty($sales)): ?>

                        <?php $i = 1; ?>

                        <?php foreach($sales as $sale): ?>

                            <tr>

                                <td><?= $i++; ?></td>

                                <td>

                                    <span class="fw-semibold text-primary">

                                        <?= esc($sale['invoice_no']); ?>

                                    </span>

                                </td>

                                <td>

                                    <?= esc($sale['customer_name'] ?? 'Walk In Customer'); ?>

                                </td>

                               <td>

<span class="fw-bold text-primary">

Tsh <?= number_format($sale['grand_total'],2); ?>

</span>

</td>
<td>

<span class="text-danger">

Tsh <?= number_format($sale['cost_total'] ?? 0,2); ?>

</span>

</td>
<td>

<?php 

$profit = 
($sale['grand_total'] ?? 0)
-
($sale['cost_total'] ?? 0);

?>


<span class="fw-bold text-success">

Tsh <?= number_format($profit,2); ?>

</span>


</td>

                                <td>

                                    <?= date('d M Y', strtotime($sale['created_at'])); ?>

                                </td>

                                <td class="text-center">

                                    <a href="<?= site_url('sales/report/view/'.$sale['id']); ?>"
                                    class="btn btn-sm btn-outline-primary">

                                        <i class="fas fa-eye"></i>

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="8"
                                class="text-center text-muted py-4">

                                <i class="fas fa-folder-open fa-2x mb-3"></i>

                                <br>

                                No sales records found.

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


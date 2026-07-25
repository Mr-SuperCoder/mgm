
<?= $this->include('layout/header'); ?>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h3>Invoice Details</h3>

        <div>

            <a href="<?= site_url('sales/sell') ?>" class="btn btn-secondary">
                Back
            </a>

            <a href="<?= site_url('sales/sell/edit/'.$sale['id']) ?>" class="btn btn-primary">
                Edit Invoice
            </a>

            <a href="<?= site_url('sales/sell/download/'.$sale['id']) ?>" class="btn btn-success">
    Download PDF
</a>

        </div>

    </div>

    <!-- INVOICE HEADER -->
    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <div class="row">

                <div class="col-md-6">
                    <h5 class="fw-bold">Invoice Information</h5>

                    <p>
                        <strong>Invoice No:</strong>
                        INV-<?= str_pad($sale['id'], 5, '0', STR_PAD_LEFT) ?>
                    </p>

                    <p>
                        <strong>Date:</strong>
                        <?= esc($sale['created_at'] ?? '-') ?>
                    </p>
                </div>

                <div class="col-md-6 text-md-end">

                    <h5 class="fw-bold">Customer</h5>

                    <p>
                        <?= esc($sale['customer_name'] ?? '-') ?>
                    </p>

                </div>

            </div>

        </div>

    </div>

    <!-- ITEMS -->
    <div class="card shadow-sm">

        <div class="card-body">

            <h5 class="mb-3">Invoice Items</h5>

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">
                        <tr>
                            <th width="60">SN</th>
                            <th>Item</th>
                            <th>Category</th>
                            <th width="100">Qty</th>
                            <th width="150">Price (Ts)</th>
                            <th width="180">Total (Ts)</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($items)): ?>

                            <?php $sn = 1; ?>

                            <?php foreach ($items as $item): ?>

                                <tr>

                                    <td><?= $sn++ ?></td>

                                    <td>
                                        <?= esc($item['item_name'] ?? 'Unknown Item') ?>
                                    </td>

                                    <td>
                                        <?= esc($item['category_name'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= esc($item['qty'] ?? 0) ?>
                                    </td>

                                    <td>
                                        <?= number_format($item['price'] ?? 0, 2) ?>
                                    </td>

                                    <td>
                                        <?= number_format($item['total'] ?? 0, 2) ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    No items found
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                    <tfoot>

                        <tr>

                            <th colspan="5" class="text-end">
                                Grand Total
                            </th>

                            <th>
                                Ts <?= number_format($sale['grand_total'] ?? 0, 2) ?>
                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>

        </div>

    </div>

</div>

<style>
@media print {

    .btn,
    .navbar,
    footer {
        display: none !important;
    }

    body {
        background: #fff;
    }

    .card {
        border: 1px solid #000;
    }

}
</style>

<?= $this->include('layout/footer'); ?>


<?= $this->include('layout/header'); ?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Purchase Order Details</h3>

        <!-- RIGHT SIDE BUTTONS -->
        <div class="d-flex gap-2">

            <!-- EDIT BUTTON -->
            <a href="<?= site_url('inventory/purchase-orders/edit/'.$po['id']) ?>"
               class="btn btn-success">
                Edit
            </a>

            <!-- DOWNLOAD BUTTON -->
            <a href="<?= site_url('inventory/purchase-orders/download/'.$po['id']) ?>"
               class="btn btn-primary">
                Download PDF
            </a>

        </div>
    </div>

    <div class="card p-3 mb-3">
        <p><strong>PO Number:</strong> <?= esc($po['po_number']) ?></p>
        <p><strong>Supplier:</strong> <?= esc($po['supplier_name']) ?></p>
        <p><strong>Order Date:</strong> <?= esc($po['order_date']) ?></p>

        <p>
            <strong>Status:</strong>

            <?php if($po['status'] == 'Pending'): ?>
                <span class="badge bg-warning">Pending</span>
            <?php elseif($po['status'] == 'Received'): ?>
                <span class="badge bg-success">Received</span>
            <?php else: ?>
                <span class="badge bg-danger">Cancelled</span>
            <?php endif; ?>
        </p>
    </div>

    <div class="card p-3">

        <h5>Items</h5>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Category</th>
                    <th>Qty</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($items)): ?>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= esc($item['item_name']) ?></td>
                            <td><?= esc($item['category_name']) ?></td>
                            <td><?= esc($item['qty']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            No items found
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>

</div>

<?= $this->include('layout/footer'); ?>
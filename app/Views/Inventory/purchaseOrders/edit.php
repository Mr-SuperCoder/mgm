<?= $this->include('layout/header'); ?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Edit Purchase Order</h3>

        <a href="<?= site_url('inventory/purchase-orders/view/'.$po['id']) ?>"
           class="btn btn-secondary">
            Back
        </a>
    </div>

    <form method="post"
          action="<?= site_url('inventory/purchase-orders/update/'.$po['id']) ?>"
          class="card p-3">

        <!-- PO INFO -->
        <div class="row">

            <div class="col-md-4 mb-3">
                <label>PO Number</label>
                <input type="text" class="form-control"
                       value="<?= esc($po['po_number']) ?>" disabled>
            </div>

            <div class="col-md-4 mb-3">
                <label>Supplier</label>
                <input type="text" class="form-control"
                       value="<?= esc($po['supplier_name']) ?>" disabled>
            </div>

            <div class="col-md-4 mb-3">
                <label>Order Date</label>
                <input type="date"
                       name="order_date"
                       class="form-control"
                       value="<?= esc($po['order_date']) ?>">
            </div>

        </div>

        <!-- STATUS -->
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="Pending"   <?= $po['status']=='Pending'?'selected':'' ?>>Pending</option>
                <option value="Received"  <?= $po['status']=='Received'?'selected':'' ?>>Received</option>
                <option value="Cancelled" <?= $po['status']=='Cancelled'?'selected':'' ?>>Cancelled</option>
            </select>
        </div>

        <hr>

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5>Items</h5>

            <button type="button"
                    class="btn btn-sm btn-primary"
                    onclick="addRow()">
                + Add Item
            </button>
        </div>

        <!-- TABLE -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Category</th>
                    <th>Qty</th>
                    
                </tr>
            </thead>

            <tbody>

                <?php foreach ($items as $index => $i): ?>
                    <tr>

                        <!-- ITEM -->
                        <td>
                            <select name="items[<?= $index ?>][item_id]"
                                    class="form-control" required>
                                <option value="">Select Item</option>

                                <?php foreach ($allItems as $item): ?>
                                    <option value="<?= $item['id'] ?>"
                                        <?= $item['id'] == $i['item_id'] ? 'selected' : '' ?>>
                                        <?= esc($item['name']) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </td>

                        <!-- CATEGORY (EDITABLE FIX) -->
                        <td>
                            <select name="items[<?= $index ?>][category_id]"
                                    class="form-control" required>

                                <option value="">Select Category</option>

                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"
                                        <?= $cat['id'] == $i['category_id'] ? 'selected' : '' ?>>
                                        <?= esc($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </td>

                        <!-- QTY -->
                        <td>
                            <input type="number"
                                   name="items[<?= $index ?>][qty]"
                                   class="form-control"
                                   value="<?= esc($i['qty']) ?>">
                        </td>

                        

                    </tr>
                <?php endforeach; ?>

            </tbody>
        </table>

        <button type="submit" class="btn btn-success w-100">
            Update Purchase Order
        </button>

    </form>

</div>

<!-- ADD ROW JS -->
<script>
function addRow()
{
    let table = document.querySelector("tbody");

    let row = `
        <tr>

            <td>
                <select name="items[][item_id]" class="form-control" required>
                    <option value="">Select Item</option>
                    <?php foreach ($allItems as $item): ?>
                        <option value="<?= $item['id'] ?>">
                            <?= esc($item['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>

            <td>
                <select name="items[][category_id]" class="form-control" required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>">
                            <?= esc($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>

            <td>
                <input type="number" name="items[][qty]" class="form-control">
            </td>

            <td>
                <input type="number" step="0.01" name="items[][cost_price]" class="form-control">
            </td>

        </tr>
    `;

    table.insertAdjacentHTML('beforeend', row);
}
</script>

<?= $this->include('layout/footer'); ?>
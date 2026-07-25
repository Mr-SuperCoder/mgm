<?= $this->include('layout/header'); ?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Edit Invoice</h3>

        <a href="<?= site_url('sales/sell/view/'.$sale['id']) ?>" class="btn btn-secondary">
            Back
        </a>
    </div>

    <form method="POST" action="<?= site_url('sales/sell/update/'.$sale['id']) ?>">

        <!-- CUSTOMER -->
        <div class="card p-3 mb-3">
            <div class="row">

                <div class="col-md-6">
                    <label>Customer</label>
                    <select name="customer_id" class="form-control" required>
                        <option value="">Select Customer</option>
                        <?php foreach($customers as $c): ?>
                            <option value="<?= $c['id'] ?>"
                                <?= $sale['customer_id'] == $c['id'] ? 'selected' : '' ?>>
                                <?= esc($c['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Date</label>
                    <input type="date" class="form-control"
                           value="<?= date('Y-m-d', strtotime($sale['created_at'])) ?>">
                </div>

            </div>
        </div>

        <!-- ITEMS -->
        <div class="card p-3">

            <h5>Invoice Items</h5>

            <table class="table table-bordered" id="itemsTable">

                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($items as $i => $item): ?>

                    <tr>

                        <!-- ITEM -->
                        <td>
                            <select name="items[<?= $i ?>][part_id]" class="form-control" required>
                                <option value="">Select Item</option>

                                <?php foreach($parts as $p): ?>
                                    <option value="<?= $p['id'] ?>"
                                        <?= $p['id'] == $item['part_id'] ? 'selected' : '' ?>>
                                        <?= esc($p['item_name']) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </td>

                        <!-- QTY -->
                        <td>
                            <input type="number"
                                   name="items[<?= $i ?>][qty]"
                                   value="<?= $item['qty'] ?>"
                                   class="form-control"
                                   required>
                        </td>

                        <!-- PRICE -->
                        <td>
                            <input type="number"
                                   name="items[<?= $i ?>][price]"
                                   value="<?= $item['price'] ?>"
                                   class="form-control"
                                   required>
                        </td>

                        <!-- TOTAL -->
                        <td>
                            <input type="text"
                                   value="<?= $item['total'] ?>"
                                   class="form-control"
                                   readonly>
                        </td>

                        <!-- REMOVE -->
                        <td>
                            <button type="button" class="btn btn-danger btn-sm remove-row">
                                X
                            </button>
                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

            <button type="button" class="btn btn-secondary btn-sm" id="addRow">
                + Add Item
            </button>

        </div>

        <!-- BUTTON -->
        <div class="mt-3">
            <button class="btn btn-success w-100">
                Update Invoice
            </button>
        </div>

    </form>

</div>

<!-- JS -->
<script>
let index = <?= count($items) ?>;

/* ADD ROW */
document.getElementById('addRow').addEventListener('click', function () {

    let row = `
    <tr>

        <td>
            <select name="items[${index}][part_id]" class="form-control" required>
                <option value="">Select Item</option>
                <?php foreach($parts as $p): ?>
                    <option value="<?= $p['id'] ?>">
                        <?= esc($p['item_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </td>

        <td>
            <input type="number" name="items[${index}][qty]" class="form-control" required>
        </td>

        <td>
            <input type="number" name="items[${index}][price]" class="form-control" required>
        </td>

        <td>
            <input type="text" class="form-control" readonly>
        </td>

        <td>
            <button type="button" class="btn btn-danger btn-sm remove-row">X</button>
        </td>

    </tr>`;

    document.querySelector('#itemsTable tbody').insertAdjacentHTML('beforeend', row);
    index++;
});

/* REMOVE ROW */
document.addEventListener('click', function (e) {
    if (e.target.classList.contains('remove-row')) {
        e.target.closest('tr').remove();
    }
});
</script>

<?= $this->include('layout/footer'); ?>
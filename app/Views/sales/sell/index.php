<?= $this->include('layout/header'); ?>

<div class="container-fluid mt-4">

    <!-- ALERTS -->
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="fw-bold">Sales / Invoice System</h3>
            <p class="text-muted mb-0">Manage invoices and sales transactions</p>
        </div>

        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#saleModal">
            + New Invoice
        </button>
    </div>

    <!-- SEARCH + DATE FILTER -->
    <div class="row mb-3">
        <div class="col-md-6">
            <input type="text" id="searchInput" class="form-control" placeholder="Search invoice, customer...">
        </div>

        <div class="col-md-3">
            <input type="date" id="dateFilter" class="form-control">
        </div>
    </div>

    <!-- TABLE -->
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-hover table-bordered align-middle" id="salesTable">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Invoice</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="salesBody">

                    <?php if(!empty($sales)): ?>
                        <?php foreach($sales as $sale): ?>
                            <tr class="search-row">

                                <td><?= $sale['id'] ?></td>

                                <td>
                                    INV-<?= str_pad($sale['id'], 5, '0', STR_PAD_LEFT) ?>
                                </td>

                                <td><?= esc($sale['customer_name'] ?? '-') ?></td>

                                <td>Ts <?= number_format($sale['grand_total'] ?? 0, 2) ?></td>

                                <td class="date-cell">
                                    <?= date('Y-m-d', strtotime($sale['created_at'])) ?>
                                </td>

                                <td class="text-center">
    <a href="<?= site_url('sales/sell/view/'.$sale['id']) ?>"
       class="btn btn-sm btn-info text-white"
       title="View">
        <i class="fas fa-eye"></i>
    </a>

    <a href="<?= site_url('sales/sell/edit/'.$sale['id']) ?>"
       class="btn btn-sm btn-primary"
       title="Edit">
        <i class="fas fa-edit"></i>
    </a>

    <a href="<?= site_url('sales/sell/delete/'.$sale['id']) ?>"
       class="btn btn-sm btn-danger"
       title="Delete"
       onclick="return confirm('Delete this invoice?')">
        <i class="fas fa-trash"></i>
    </a>
</td>

                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">No sales found</td>
                        </tr>
                    <?php endif; ?>

                    </tbody>
                </table>

            </div>
        </div>
    </div>

</div>

<!-- ================= MODAL ================= -->
<div class="modal fade" id="saleModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">

        <form method="POST" action="<?= site_url('sales/sell/store') ?>" class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Create Invoice</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Customer</label>
                        <select name="customer_id" class="form-select" required>
                            <option value="">Select Customer</option>
                            <?php foreach($customers as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= esc($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>Date</label>
                        <input type="date" name="created_at" class="form-control" value="<?= date('Y-m-d') ?>">
                    </div>
                </div>

                <hr>

                <table class="table table-bordered" id="itemsTable">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Category</th>
                            <th>Stock</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>
                                <select name="items[0][part_id]" class="form-select part-select" required>
                                    <option value="">Select Item</option>
                                    <?php foreach($parts as $p): ?>
                                        <option value="<?= $p['id'] ?>"
                                            data-category="<?= esc($p['category_name']) ?>"
                                            data-stock="<?= $p['qty'] ?>"
                                            data-price="<?= $p['selling_price'] ?>">
                                            <?= esc($p['item_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>

                            <td><input class="form-control category" readonly></td>
                            <td><input class="form-control stock" readonly></td>

                            <td><input type="number" name="items[0][qty]" class="form-control qty"></td>
                            <td><input type="number" name="items[0][price]" class="form-control price"></td>

                            <td><input class="form-control total" readonly></td>

                            <td><button type="button" class="btn btn-danger btn-sm remove-row">X</button></td>
                        </tr>
                    </tbody>
                </table>

                <button type="button" class="btn btn-secondary btn-sm" id="addRow">+ Add Item</button>

                <hr>

                <h5>Grand Total: Ts <span id="grandTotal">0.00</span></h5>

            </div>

            <div class="modal-footer">
                <button class="btn btn-success w-100">Save Invoice</button>
            </div>

        </form>

    </div>
</div>

<!-- ================= SCRIPT ================= -->
<script>

let index = 1;

/* SEARCH FIXED */
document.getElementById('searchInput').addEventListener('input', function () {

    let value = this.value.toLowerCase().trim();

    document.querySelectorAll('.search-row').forEach(row => {

        let text = row.innerText.toLowerCase();

        row.style.display = text.includes(value) ? '' : 'none';
    });

});

/* DATE FILTER FIXED */
document.getElementById('dateFilter').addEventListener('change', function () {

    let value = this.value;

    document.querySelectorAll('.search-row').forEach(row => {

        let dateCell = row.querySelector('.date-cell');

        if (!value || dateCell.innerText === value) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });

});

/* ADD ROW */
document.getElementById('addRow').addEventListener('click', function () {

    let row = `
    <tr>
        <td>
            <select name="items[${index}][part_id]" class="form-select part-select" required>
                <option value="">Select Item</option>
                <?php foreach($parts as $p): ?>
                    <option value="<?= $p['id'] ?>"
                        data-category="<?= esc($p['category_name']) ?>"
                        data-stock="<?= $p['qty'] ?>"
                        data-price="<?= $p['selling_price'] ?>">
                        <?= esc($p['item_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </td>

        <td><input class="form-control category" readonly></td>
        <td><input class="form-control stock" readonly></td>
        <td><input type="number" name="items[${index}][qty]" class="form-control qty"></td>
        <td><input type="number" name="items[${index}][price]" class="form-control price"></td>
        <td><input class="form-control total" readonly></td>
        <td><button type="button" class="btn btn-danger btn-sm remove-row">X</button></td>
    </tr>`;

    document.querySelector('#itemsTable tbody').insertAdjacentHTML('beforeend', row);
    index++;
});

/* REMOVE ROW */
document.addEventListener('click', function (e) {
    if (e.target.classList.contains('remove-row')) {
        e.target.closest('tr').remove();
        calculateGrandTotal();
    }
});

/* AUTO CALC */
document.addEventListener('change', function (e) {

    if (e.target.classList.contains('part-select')) {

        let row = e.target.closest('tr');
        let opt = e.target.options[e.target.selectedIndex];

        row.querySelector('.category').value = opt.dataset.category || '';
        row.querySelector('.stock').value = opt.dataset.stock || '';
        row.querySelector('.price').value = opt.dataset.price || '';

        calculateRow(row);
    }

});

document.addEventListener('input', function (e) {

    if (e.target.classList.contains('qty') || e.target.classList.contains('price')) {
        calculateRow(e.target.closest('tr'));
    }

});

function calculateRow(row) {
    let qty = row.querySelector('.qty').value || 0;
    let price = row.querySelector('.price').value || 0;

    row.querySelector('.total').value = (qty * price).toFixed(2);

    calculateGrandTotal();
}

function calculateGrandTotal() {

    let sum = 0;

    document.querySelectorAll('.total').forEach(el => {
        sum += parseFloat(el.value) || 0;
    });

    document.getElementById('grandTotal').innerText = sum.toFixed(2);
}

</script>
<style>

    .modal{
    z-index:99999 !important;
}

.modal-backdrop{
    z-index:99998 !important;
}

.modal-dialog{
    max-width:900px;
}

.modal-content{
    border-radius:12px;
}
</style>
<?= $this->include('layout/footer'); ?>
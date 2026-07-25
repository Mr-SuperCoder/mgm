<?= $this->include('layout/header'); ?>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<style>
.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:15px;
    margin-bottom:20px;
}

.card-box{
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.search-box{
    max-width:350px;
}

.table-responsive{
    overflow-x:auto;
}
</style>

<!-- ================= HEADER ================= -->
<div class="page-header">
    <div>
        <h3>Purchase Orders</h3>
        <p class="text-muted mb-0">Manage supplier purchase orders</p>
    </div>

    <button class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#addPurchaseOrderModal">
        + New Purchase Order
    </button>
</div>

<!-- ================= LIST ================= -->
<div class="card-box">

    <div class="mb-3">
        <input type="text"
               id="searchInput"
               class="form-control search-box"
               placeholder="Search PO, supplier, date, status...">
    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>PO Number</th>
                    <th>Supplier</th>
                    <th>Order Date</th>
                    <th>Status</th>
                    <th width="180">Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if(!empty($purchaseOrders)): ?>
                    <?php foreach($purchaseOrders as $po): ?>
                        <tr class="po-row">
                            <td><?= esc($po['id']) ?></td>
                            <td><?= esc($po['po_number']) ?></td>
                            <td><?= esc($po['supplier_name']) ?></td>
                            <td><?= esc($po['order_date']) ?></td>
                            <td>
                                <?php if($po['status'] == 'Pending'): ?>
                                    <span class="badge bg-warning">Pending</span>
                                <?php elseif($po['status'] == 'Received'): ?>
                                    <span class="badge bg-success">Received</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Cancelled</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <a href="<?= site_url('inventory/purchase-orders/view/'.$po['id']) ?>"
                                class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="<?= site_url('inventory/purchase-orders/edit/'.$po['id']) ?>"
                                class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <a href="<?= site_url('inventory/purchase-orders/delete/'.$po['id']) ?>"
                                class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete this purchase order?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">No purchase orders found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>
</div>

<!-- ================= CREATE MODAL ================= -->
<div class="modal fade" id="addPurchaseOrderModal" tabindex="-1">
<div class="modal-dialog modal-xl modal-dialog-centered">

<form method="post"
      action="<?= site_url('inventory/purchase-orders/store') ?>"
      class="modal-content">

    <div class="modal-header">
        <h5 class="modal-title">Create Purchase Order</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>

    <div class="modal-body">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Supplier</label>
                <select name="supplier_id" class="form-control" required>
                    <option value="">-- Select Supplier --</option>
                    <?php foreach($suppliers as $supplier): ?>
                        <option value="<?= $supplier['id'] ?>">
                            <?= esc($supplier['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Order Date</label>
                <input type="date"
                       name="order_date"
                       class="form-control"
                       value="<?= date('Y-m-d') ?>"
                       required>
            </div>
        </div>

        <hr>

        <h6>Order Items</h6>

        <table class="table table-bordered" id="itemsTable">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Category</th>
                    <th width="120">Qty</th>
                    <th width="80">Action</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>
                        <select name="items[0][item_id]" class="form-control" required>
                            <option value="">Select Item</option>
                            <?php foreach($items as $item): ?>
                                <option value="<?= $item['id'] ?>">
                                    <?= esc($item['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>

                    <td>
                        <select name="items[0][category_id]" class="form-control" required>
                            <option value="">Select Category</option>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>">
                                    <?= esc($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>

                    <td>
                        <input type="number" name="items[0][qty]" class="form-control" required>
                    </td>

                    <td>
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">X</button>
                    </td>
                </tr>
            </tbody>
        </table>

        <button type="button" class="btn btn-secondary btn-sm" onclick="addRow()">
            + Add Item
        </button>

    </div>

    <div class="modal-footer">
        <button type="submit" class="btn btn-success">Save Purchase Order</button>
    </div>

</form>

</div>
</div>

<!-- ================= JS ================= -->
<script>

let rowIndex = 1;

function addRow()
{
    let row = `
    <tr>
        <td>
            <select name="items[${rowIndex}][item_id]" class="form-control" required>
                <option value="">Select Item</option>
                <?php foreach($items as $item): ?>
                    <option value="<?= $item['id'] ?>"><?= esc($item['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </td>

        <td>
            <select name="items[${rowIndex}][category_id]" class="form-control" required>
                <option value="">Select Category</option>
                <?php foreach($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= esc($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </td>

        <td>
            <input type="number" name="items[${rowIndex}][qty]" class="form-control" required>
        </td>

        <td>
            <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">X</button>
        </td>
    </tr>`;

    document.querySelector('#itemsTable tbody')
        .insertAdjacentHTML('beforeend', row);

    rowIndex++;
}

function removeRow(btn)
{
    let rows = document.querySelectorAll('#itemsTable tbody tr');
    if(rows.length > 1){
        btn.closest('tr').remove();
    }
}

// SEARCH ALL FIELDS
document.getElementById('searchInput').addEventListener('keyup', function(){
    let value = this.value.toLowerCase();

    document.querySelectorAll('.po-row').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(value)
            ? ''
            : 'none';
    });
});

</script>

<?= $this->include('layout/footer'); ?>